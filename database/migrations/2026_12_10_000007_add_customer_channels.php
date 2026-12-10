<?php

use Database\Seeders\KristalContent;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inquiries', function (Blueprint $table): void {
            $table->string('source', 20)->nullable();
            $table->string('notification_status', 20)->nullable()->index();
            $table->string('notification_error', 190)->nullable();
            $table->unsignedSmallInteger('notification_attempts')->default(0);
            $table->timestamp('notified_at')->nullable();
        });
        $this->publishConfirmedContacts();
        $this->addHomeSections();
    }

    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table): void {
            $table->dropIndex(['notification_status']);
            $table->dropColumn(['source', 'notification_status', 'notification_error', 'notification_attempts', 'notified_at']);
        });
    }

    /** Replaces only the earlier defaults or empty fields, so later edits in the panel survive. */
    private function publishConfirmedContacts(): void
    {
        $row = DB::table('site_settings')->where('key', 'identity')->first();
        if (! $row) {
            return;
        }
        $value = json_decode($row->value ?? '[]', true) ?: [];
        $digits = fn (string $key): string => preg_replace('/\D/', '', (string) ($value[$key] ?? ''));
        $retired = ['', '02425285001', '05551521007', '902425285001', '905551521007'];
        foreach (['phone', 'whatsapp'] as $key) {
            if (in_array($digits($key), $retired, true)) {
                $value[$key] = '0541 225 10 07';
            }
        }
        if (in_array($digits('mobile'), $retired, true)) {
            $value['mobile'] = null;
        }
        if (blank($value['email'] ?? null)) {
            $value['email'] = 'info@kristalgroups.com';
        }
        DB::table('site_settings')->where('id', $row->id)->update(['value' => json_encode($value, JSON_THROW_ON_ERROR), 'updated_at' => now()]);
    }

    private function addHomeSections(): void
    {
        if (! DB::table('site_settings')->where('key', 'initial_content_installed')->exists()) {
            return;
        }
        $sections = fn () => DB::table('contents')->where(['type' => 'section', 'locale' => 'tr']);
        if ($sections()->whereIn('slug', ['reviews', 'quote', 'location'])->exists()) {
            return;
        }
        $cta = $sections()->where('slug', 'cta')->first();
        $order = $cta ? (int) $cta->sort_order : (int) $sections()->max('sort_order') + 1;
        $sections()->where('sort_order', '>=', $order)->increment('sort_order', 3);
        foreach (KristalContent::channelSections($order) as $section) {
            $section['meta'] = json_encode($section['meta'], JSON_THROW_ON_ERROR);
            DB::table('contents')->insertOrIgnore($section + ['created_at' => now(), 'updated_at' => now()]);
        }
        // The quote form now carries the closing call to action; the band stays available in the panel.
        if ($cta) {
            DB::table('contents')->where('id', $cta->id)->update(['status' => 'draft', 'updated_at' => now()]);
        }
    }
};
