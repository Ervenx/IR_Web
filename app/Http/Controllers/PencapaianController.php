<?php

namespace App\Http\Controllers;

use App\Models\Creator;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PencapaianController extends Controller
{
    public const WORKS_PER_PAGE = 9;

    public const CREATORS_PER_PAGE = 12;

    /**
     * /pencapaian?sort=work|creator, dengan filter opsional ?creator={slug} (selalu tab Work).
     * Nilai sort yang tidak dikenal diperlakukan sebagai work.
     */
    public function index(Request $request): View
    {
        $creator = null;
        if ($request->filled('creator')) {
            $creator = Creator::where('slug', $request->string('creator'))->withCount('works')->firstOrFail();
        }

        $sort = ! $creator && $request->query('sort') === 'creator' ? 'creator' : 'work';

        if ($sort === 'creator') {
            return view('pages.pencapaian.index', [
                'sort' => $sort,
                'creator' => null,
                'creators' => Creator::withCount('works')->newestFirst()
                    ->paginate(self::CREATORS_PER_PAGE)->withQueryString(),
            ]);
        }

        $works = Work::query()
            ->when($creator, fn ($query) => $query->whereHas('creators', fn ($query) => $query->whereKey($creator->id)))
            ->newestFirst()
            ->paginate(self::WORKS_PER_PAGE)
            ->withQueryString();

        return view('pages.pencapaian.index', compact('sort', 'creator', 'works'));
    }

    public function show(Request $request, Work $work): View
    {
        $work->load(['creators' => fn ($query) => $query->newestFirst()]);

        // Kembali ke daftar sebelumnya (halaman/filter) kalau pengunjung datang dari sana.
        $previous = url()->previous();
        $backUrl = Str::startsWith($previous, route('pencapaian.index'))
            ? $previous
            : route('pencapaian.index', ['sort' => 'work']);

        return view('pages.pencapaian.show', [
            'work' => $work,
            'backUrl' => $backUrl,
            'paragraphs' => preg_split('/\R{2,}/', trim($work->description)),
        ]);
    }
}
