<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesPhotos;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CreatorRequest;
use App\Models\Creator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CreatorController extends Controller
{
    use ManagesPhotos;

    public function index(Request $request): View
    {
        $search = trim($request->string('q'));

        // Urutan ditambahkan: kartu baru muncul di akhir deretan (frame "After Tambah").
        $creators = Creator::query()
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->orderBy('id')
            ->get();

        return view('admin.creators.index', [
            'creators' => $creators,
            'search' => $search,
            'total' => $search === '' ? $creators->count() : Creator::count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.creators.form', ['creator' => new Creator(['is_active' => true])]);
    }

    public function store(CreatorRequest $request): RedirectResponse
    {
        $creator = Creator::create([
            ...$request->safe()->except('photo'),
            'photo' => $this->storePhoto($request->file('photo'), 'creators'),
        ]);

        return $this->backToIndex($creator, "Creator \"{$creator->name}\" berhasil ditambahkan.");
    }

    public function edit(Creator $creator): View
    {
        return view('admin.creators.form', ['creator' => $creator]);
    }

    public function update(CreatorRequest $request, Creator $creator): RedirectResponse
    {
        $data = $request->safe()->except('photo');
        $oldPhoto = null;

        if ($request->hasFile('photo')) {
            $oldPhoto = $creator->photo;
            $data['photo'] = $this->storePhoto($request->file('photo'), 'creators');
        }

        $creator->update($data);
        $this->deletePhoto($oldPhoto);

        return $this->backToIndex($creator, "Creator \"{$creator->name}\" berhasil diperbarui.");
    }

    /**
     * Relasi ke work ikut terhapus (cascade di pivot), work-nya tetap ada.
     */
    public function destroy(Creator $creator): RedirectResponse
    {
        $creator->delete();
        $this->deletePhoto($creator->photo);

        return redirect()->route('admin.creators.index')
            ->with('status', "Creator \"{$creator->name}\" berhasil dihapus.");
    }

    private function backToIndex(Creator $creator, string $message): RedirectResponse
    {
        return redirect()->route('admin.creators.index')
            ->with('status', $message)
            ->with('highlight', $creator->id);
    }
}
