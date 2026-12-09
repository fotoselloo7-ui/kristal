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
            $table->string('reference', 32)->nullable()->unique();
            $table->json('project')->nullable();
            $table->json('attachments')->nullable();
            $table->text('admin_notes')->nullable();
            $table->json('status_history')->nullable();
        });
        DB::table('inquiries')->where('kind', 'quote')->select('id')->chunkById(200, function ($rows): void {
            foreach ($rows as $row) {
                DB::table('inquiries')->where('id', $row->id)->update(['reference' => 'KG-'.$row->id]);
            }
        });

        if (DB::table('site_settings')->where('key', 'initial_content_installed')->exists()
            && ! DB::table('contents')->where(['type' => 'section', 'locale' => 'tr', 'slug' => 'blog'])->exists()) {
            $cta = DB::table('contents')->where(['type' => 'section', 'locale' => 'tr', 'slug' => 'cta'])->value('sort_order');
            if ($cta !== null) {
                DB::table('contents')->where(['type' => 'section', 'locale' => 'tr'])->where('sort_order', '>=', $cta)->increment('sort_order');
            }
            $blog = KristalContent::blogSection($cta === null ? 6 : (int) $cta);
            $blog['meta'] = json_encode($blog['meta'], JSON_THROW_ON_ERROR);
            DB::table('contents')->insertOrIgnore($blog + ['created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table): void {
            $table->dropUnique(['reference']);
            $table->dropColumn(['reference', 'project', 'attachments', 'admin_notes', 'status_history']);
        });
    }
};
