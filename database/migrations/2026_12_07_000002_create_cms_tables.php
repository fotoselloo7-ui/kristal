<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('contents', function(Blueprint $t) {
            $t->id(); $t->string('type',40); $t->string('locale',12)->default('tr'); $t->string('slug');
            $t->string('title'); $t->text('excerpt')->nullable(); $t->longText('body')->nullable();
            $t->string('cover_path')->nullable(); $t->json('meta')->nullable(); $t->string('status',20)->default('draft');
            $t->unsignedInteger('sort_order')->default(0); $t->timestamp('published_at')->nullable(); $t->timestamps();
            $t->unique(['type','locale','slug']); $t->index(['type','locale','status','sort_order']);
        });
        Schema::create('site_settings', function(Blueprint $t) {
            $t->id(); $t->string('key')->unique(); $t->json('value')->nullable(); $t->timestamps();
        });
        Schema::create('inquiries', function(Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('company')->nullable(); $t->string('email')->nullable();
            $t->string('phone',40)->nullable(); $t->string('subject')->nullable(); $t->text('message');
            $t->string('status',30)->default('new'); $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('inquiries'); Schema::dropIfExists('site_settings'); Schema::dropIfExists('contents'); }
};
