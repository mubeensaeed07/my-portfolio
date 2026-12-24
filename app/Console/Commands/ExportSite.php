<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

/** Renders every page to plain HTML in dist/, which is what Vercel serves. */
class ExportSite extends Command
{
    protected $signature = 'portfolio:export';

    protected $description = 'Export the site as static files into dist/';

    private const ROOT = 'https://export.invalid';

    public function handle(): int
    {
        if (! File::exists(public_path('build/manifest.json'))) {
            $this->error('Run "npm run build" first.');

            return self::FAILURE;
        }

        // Live behaviour: no "Link not set" notes, no debug output, no database session.
        $this->laravel['env'] = 'production';
        config(['app.debug' => false, 'session.driver' => 'array']);

        $pages = ['/' => 'index.html', '/page-not-found' => '404.html'];
        foreach (config('portfolio.projects') as $project) {
            $pages['/work/'.$project['slug']] = 'work/'.$project['slug'].'.html';
        }

        // Render everything before touching dist/, so a broken page leaves the last export intact.
        $html = [];
        foreach ($pages as $uri => $file) {
            $response = $this->laravel->make(Kernel::class)->handle(Request::create(self::ROOT.$uri));
            $expected = $file === '404.html' ? 404 : 200;
            if ($response->getStatusCode() !== $expected) {
                $this->error("{$uri} returned {$response->getStatusCode()}. Nothing was exported.");

                return self::FAILURE;
            }
            // Site-relative links work on any domain.
            $html[$file] = preg_replace('~'.preg_quote(self::ROOT, '~').'/?~', '/', $response->getContent());
        }

        $dist = base_path('dist');
        File::deleteDirectory($dist);
        File::ensureDirectoryExists($dist.'/work');
        foreach (['build', 'images', 'videos'] as $folder) {
            File::copyDirectory(public_path($folder), "{$dist}/{$folder}");
        }
        foreach (['favicon.ico', 'robots.txt'] as $file) {
            File::copy(public_path($file), "{$dist}/{$file}");
        }
        foreach ($html as $file => $content) {
            File::put("{$dist}/{$file}", $content);
        }

        $this->info('Exported '.count($html).' pages to dist/.');

        return self::SUCCESS;
    }
}
