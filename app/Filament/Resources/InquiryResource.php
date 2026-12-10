<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InquiryResource\Pages\ManageInquiries;
use App\Models\Inquiry;
use App\Support\InquiryNotifier;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InquiryResource extends Resource
{
    protected static ?string $model = Inquiry::class;
    protected static ?string $modelLabel = 'Talep';
    protected static ?string $pluralModelLabel = 'Teklif ve Mesajlar';
    protected const KIND = null;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->when(static::KIND, fn (Builder $query, string $kind) => $query->where('kind', $kind));
    }

    public static function getNavigationBadge(): ?string
    {
        $failed = static::getEloquentQuery()->where('notification_status', 'failed')->count();

        return $failed ? (string) $failed : null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'danger';
    }

    public static function getNavigationBadgeTooltip(): string
    {
        return 'E-posta bildirimi başarısız olan kayıtlar';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            View::make('filament.inquiry-project')->columnSpanFull(),
            Textarea::make('admin_notes')->label('Yönetici notları')->maxLength(6000)->rows(4)
                ->columnSpanFull()->visible(fn (?Inquiry $record) => $record?->kind === 'quote'),
            Select::make('status')->label('Durum')->options(fn (Inquiry $record) => $record->statuses())->required()
                ->rules([fn (Inquiry $record) => Rule::in(array_keys($record->statuses()))]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Gönderen')->searchable(),
            TextColumn::make('reference')->label('Talep numarası')->searchable(),
            TextColumn::make('kind')->label('Tür')->visible(static::KIND === null)->formatStateUsing(fn ($state) => Inquiry::KINDS[$state] ?? $state),
            TextColumn::make('subject')->label('Konu')->limit(60)->searchable(),
            TextColumn::make('status')->label('Durum')->badge()->color(fn ($state) => match ($state) {
                'new' => 'primary', 'approved', 'answered', 'closed' => 'success', 'rejected' => 'danger', default => 'warning',
            })->formatStateUsing(fn ($state, Inquiry $record) => $record->statuses()[$state] ?? $state),
            TextColumn::make('source')->label('Kaynak')->formatStateUsing(fn ($state) => Inquiry::SOURCES[$state] ?? $state)->placeholder('—')->toggleable(),
            TextColumn::make('notification_status')->label('E-posta')->badge()->placeholder('—')
                ->color(fn ($state) => match ($state) { 'sent' => 'success', 'failed' => 'danger', default => 'warning' })
                ->formatStateUsing(fn ($state) => Inquiry::NOTIFICATIONS[$state] ?? $state),
            TextColumn::make('created_at')->label('Tarih')->dateTime('d.m.Y H:i')->timezone('Europe/Istanbul')->sortable(),
        ])->defaultSort('created_at', 'desc')->filters([
            SelectFilter::make('kind')->label('Tür')->visible(static::KIND === null)->options(Inquiry::KINDS),
            SelectFilter::make('status')->label('Durum')->options(in_array(static::KIND, ['message', 'support'], true) ? Inquiry::STATUSES : Inquiry::QUOTE_STATUSES),
        ])->recordActions([
            EditAction::make()->label('Ayrıntılar')->icon('heroicon-o-eye')->modalWidth(Width::FourExtraLarge)
                ->modalHeading(fn (Inquiry $record) => match ($record->kind) { 'quote' => 'Teklif ayrıntıları', 'support' => 'Destek talebi', default => 'İletişim mesajı' })
                ->using(function (Inquiry $record, array $data): Inquiry {
                return DB::transaction(function () use ($record, $data): Inquiry {
                    $current = Inquiry::query()->lockForUpdate()->findOrFail($record->id);
                    if ($current->kind === 'quote') {
                        $current->admin_notes = $data['admin_notes'] ?? null;
                        if ($current->status !== $data['status']) {
                            $history = $current->status_history ?? [['status' => $current->status, 'at' => null]];
                            $history[] = ['status' => $data['status'], 'at' => now()->toIso8601String(), 'user_id' => auth()->id()];
                            $current->status_history = $history;
                        }
                    }
                    $current->status = $data['status'];
                    $current->save();

                    return $current;
                });
            }),
            Action::make('reply')->label('Yanıtla')->icon('heroicon-o-paper-airplane')
                ->visible(fn (Inquiry $record) => filled($record->email) && auth()->user()?->can('update', $record))
                ->modalHeading(fn (Inquiry $record) => 'Yanıt · '.$record->reference)
                ->modalDescription(fn (Inquiry $record) => 'Yanıtınız '.$record->email.' adresine imzalı e-posta olarak gönderilir.')
                ->modalSubmitActionLabel('Yanıtı gönder')
                ->schema([Textarea::make('body')->label('Yanıtınız')->required()->maxLength(5000)->rows(8)])
                ->action(function (Inquiry $record, array $data, Action $action): void {
                    abort_unless(auth()->user()?->can('update', $record), 403);
                    $status = null;
                    RateLimiter::attempt('kristal-reply:'.$record->id, 3, function () use ($record, $data, &$status): void {
                        $status = InquiryNotifier::reply($record->fresh(), $data['body'], auth()->id());
                    }, 60);
                    match ($status) {
                        'sent' => Notification::make()->title('Yanıt müşteriye e-posta ile gönderildi.')->success()->send(),
                        'not_configured' => Notification::make()->title('SMTP ayarları henüz etkin değil.')->warning()->send(),
                        'no_email' => Notification::make()->title('Bu talepte geçerli bir e-posta adresi yok.')->warning()->send(),
                        null => Notification::make()->title('Bir dakika sonra tekrar deneyin.')->warning()->send(),
                        default => Notification::make()->title('Yanıt gönderilemedi. Yazdığınız metin korunuyor; SMTP ayarlarını kontrol edin.')->danger()->send(),
                    };
                    if ($status !== 'sent') {
                        $action->halt();
                    }
                }),
            Action::make('resend')->label('Yeniden gönder')->icon('heroicon-o-arrow-path')->color('warning')
                ->requiresConfirmation()->modalDescription('Bildirim e-postası aynı kayıt için yeniden gönderilir. Yeni talep oluşturulmaz.')
                ->visible(fn (Inquiry $record) => $record->notification_status !== 'sent' && auth()->user()?->can('update', $record))
                ->action(function (Inquiry $record): void {
                    abort_unless(auth()->user()?->can('update', $record), 403);
                    $status = null;
                    RateLimiter::attempt('kristal-resend:'.$record->id, 3, function () use ($record, &$status): void {
                        $status = InquiryNotifier::send($record->fresh(), receipt: false);
                    }, 60);
                    match ($status) {
                        'sent' => Notification::make()->title('Bildirim SMTP sunucusuna teslim edildi.')->success()->send(),
                        'not_configured' => Notification::make()->title('SMTP ayarları henüz etkin değil.')->warning()->send(),
                        null => Notification::make()->title('Bir dakika sonra tekrar deneyin.')->warning()->send(),
                        default => Notification::make()->title('Gönderim yine başarısız. SMTP ayarlarını kontrol edin.')->danger()->send(),
                    };
                }),
            DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageInquiries::route('/')];
    }
}
