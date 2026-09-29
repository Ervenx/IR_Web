<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesPhotos;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WorkRequest;
use App\Models\Creator;
use App\Models\Work;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WorkController extends Controller
{
    use ManagesPhotos;

    public function index(Request $request): View
    {
        $search = trim($request->string('q'));

        $works = Work::query()
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('title', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%")))
            ->newestFirst()
            ->get();

        return view('admin.works.index', [
            'works' => $works,
            'search' => $search,
            'total' => $search === '' ? $works->count() : Work::count(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Work(['year' => now()->year]));
    }

    public function store(WorkRequest $request): RedirectResponse
    {
        $photo = $this->storePhoto($request->file('photo'), 'works');

        $work = DB::transaction(function () use ($request, $photo) {
            $work = Work::create([...$request->safe()->except(['photo', 'creators']), 'photo' => $photo]);
            $work->creators()->sync($request->validated('creators'));

            return $work;
        });

        return $this->backToIndex($work, "Product \"{$work->title}\" berhasil ditambahkan.");
    }

    public function edit(Work $work): View
    {
        return $this->form($work->load('creators'));
    }

    public function update(WorkRequest $request, Work $work): RedirectResponse
    {
        $data = $request->safe()->except(['photo', 'creators']);
        $oldPhoto = null;

        if ($request->hasFile('photo')) {
            $oldPhoto = $work->photo;
            $data['photo'] = $this->storePhoto($request->file('photo'), 'works');
        }

        DB::transaction(function () use ($work, $data, $request) {
            $work->update($data);
            $work->creators()->sync($request->validated('creators'));
        });
        $this->deletePhoto($oldPhoto);

        return $this->backToIndex($work, "Product \"{$work->title}\" berhasil diperbarui.");
    }

    public function destroy(Work $work): RedirectResponse
    {
        $work->delete();
        $this->deletePhoto($work->photo);

        return redirect()->route('admin.works.index')
            ->with('status', "Product \"{$work->title}\" berhasil dihapus.");
    }

    private function form(Work $work): View
    {
        return view('admin.works.form', [
            'work' => $work,
            'creators' => Creator::newestFirst()->get(),
            'categories' => Work::query()->distinct()->orderBy('category')->pluck('category'),
        ]);
    }

    private function backToIndex(Work $work, string $message): RedirectResponse
    {
        return redirect()->route('admin.works.index')
            ->with('status', $message)
            ->with('highlight', $work->id);
    }
}
