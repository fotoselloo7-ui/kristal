<?php

declare(strict_types=1);

use App\Models\Content;
use App\Models\MediaAsset;
use App\Support\Site;
use Database\Seeders\KristalBlog;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

foreach ([
    'APP_ENV' => 'testing',
    'APP_KEY' => 'base64:'.base64_encode(random_bytes(32)),
    'APP_CONFIG_CACHE' => sys_get_temp_dir().'/kristal-blog-test-'.bin2hex(random_bytes(12)).'.php',
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => ':memory:',
    'DB_URL' => '',
    'CACHE_STORE' => 'array',
] as $key => $value) {
    $_ENV[$key] = $_SERVER[$key] = $value;
}

require dirname(__DIR__).'/vendor/autoload.php';
$app = require dirname(__DIR__).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
Storage::fake('public');

function verify(bool $passes, string $check): void
{
    if (! $passes) {
        throw new RuntimeException($check);
    }

    echo 'OK '.$check.PHP_EOL;
}

verify(Artisan::call('migrate', ['--seed' => true]) === 0, 'Isolated blog fixture setup');
verify(KristalBlog::import() === 10, 'Fresh import inserts 10 draft articles');
verify(Content::where('type', 'post')->where('status', 'draft')->count() === 10 && (new Site)->latestPosts()->isEmpty(),
    'Drafts remain outside the public website');
verify(MediaAsset::count() === 50 && MediaAsset::all()->every(fn (MediaAsset $asset) =>
    filled($asset->alt_text) && Storage::disk('public')->exists($asset->file_path) && $asset->isInUse()),
    'All media are registered, stored and protected from deletion while referenced');

foreach (Content::where('type', 'post')->get() as $article) {
    $words = $article->editorialWordCount();
    verify($words >= 1100 && $words <= 1600 && count($article->meta['faq']) === 5 && count($article->meta['related']) === 6
        && count(array_filter(array_column($article->meta['blocks'], 'media_id'))) === 2,
        $article->slug.' editorial requirements and real related records');
}

$edited = Content::where('slug', KristalBlog::SLUGS[0])->firstOrFail();
$edited->update(['title' => 'Editör tarafından düzenlenen yazı', 'slug' => 'editor-basligi']);
verify(KristalBlog::import() === 0 && $edited->fresh()->title === 'Editör tarafından düzenlenen yazı'
    && $edited->fresh()->meta['canonical'] === '/blog/editor-basligi' && MediaAsset::count() === 50,
    'Repeat import preserves edits and renamed canonical without duplicates');

$app->instance('env', 'production');
$productionRejected = false;
try {
    KristalBlog::import(publishDemo: true);
} catch (RuntimeException $error) {
    $productionRejected = str_contains($error->getMessage(), 'yalnız yerel');
} finally {
    $app->instance('env', 'testing');
}
verify($productionRejected && Content::where('type', 'post')->where('status', 'published')->doesntExist(),
    'Production rejects the local demo publication switch');
