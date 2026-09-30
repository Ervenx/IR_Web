<?php

namespace App\Http\Controllers;

use App\Models\Work;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    /** robots.txt dinamis supaya baris Sitemap memakai APP_URL. */
    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            '',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    /** Halaman publik + semua detail Work. */
    public function sitemap(): Response
    {
        $latestWork = Work::max('updated_at');

        $urls = collect([
            ['loc' => route('home'), 'lastmod' => null],
            ['loc' => route('belajar'), 'lastmod' => null],
            ['loc' => route('struktur'), 'lastmod' => null],
            ['loc' => route('pencapaian.index'), 'lastmod' => $latestWork],
            ['loc' => route('pencapaian.index', ['sort' => 'creator']), 'lastmod' => null],
        ])->concat(
            Work::query()->newestFirst()->get(['slug', 'updated_at'])
                ->map(fn (Work $work) => ['loc' => route('pencapaian.show', $work), 'lastmod' => $work->updated_at])
        );

        return response()
            ->view('seo.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
