<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InquiryResource\Pages\ManageInquiries;
use App\Models\Inquiry;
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
            TextColumn::make('kind')->label('Tür')->visible(static::KIND === null)->formatStateUsing(fn ($state) => $state === 'quote' ? 'Teklif' : 'Mesaj'),
            TextColumn::make('subject')->label('Konu')->limit(60)->searchable(),
            TextColumn::make('status')->label('Durum')->badge()->color(fn ($state) => match ($state) {
                'new' => 'primary', 'approved', 'closed' => 'success', 'rejected' => 'danger', default => 'warning',
            })->formatStateUsing(fn ($state, Inquiry $record) => $record->statuses()[$state] ?? $state),
            TextColumn::make('created_at')->label('Tarih')->dateTime('d.m.Y H:i')->timezone('Europe/Istanbul')->sortable(),
        ])->defaultSort('created_at', 'desc')->filters([
            SelectFilter::make('kind')->label('Tür')->visible(static::KIND === null)->options(['quote' => 'Teklif', 'message' => 'Mesaj']),
            SelectFilter::make('status')->label('Durum')->options(static::KIND === 'message' ? Inquiry::STATUSES : Inquiry::QUOTE_STATUSES),
        ])->recordActions([
            EditAction::make()->label('Ayrıntılar')->icon('heroicon-o-eye')->modalWidth(Width::FourExtraLarge)
                ->modalHeading(fn (Inquiry $record) => $record->kind === 'quote' ? 'Teklif ayrıntıları' : 'İletişim mesajı')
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
            DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageInquiries::route('/')];
    }
}
