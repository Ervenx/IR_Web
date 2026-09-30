{{-- Dashboard Work / "Product" (Figma 429-906, state: 469-136, 469-381, 441-44). --}}
@extends('layouts.admin')

@section('title', 'Work')

@section('content')
    <div x-data="{ deleting: null }" class="mx-auto w-full max-w-[1200px] px-4 sm:px-6 xl:px-0">
        <x-admin.page-header title="Tambah Product" :search-url="route('admin.works.index')" :create-url="route('admin.works.create')"
                             :search="$search" search-label="Cari product berdasarkan judul atau kategori">
            Di halaman sini kita bisa tambahkan Product yang dihasilkan dari teman-teman Asisten aktif, maupun Non-aktif
        </x-admin.page-header>

        @if ($works->isEmpty())
            <p class="mt-14 border-2 border-dashed border-neutral-dark bg-neutral-normal px-6 py-10 text-center font-heading text-lg xl:mt-[53px]">
                {{ $search === '' ? 'Belum ada product. Tambahkan lewat tombol "Add New".' : 'Tidak ada product yang cocok.' }}
            </p>
        @else
            <ul class="mt-10 flex snap-x gap-5 overflow-x-auto pb-4 xl:mt-[53px]" aria-label="Daftar product">
                @foreach ($works as $work)
                    @php($highlight = session('highlight') === $work->id)
                    <li x-data="{ menuOpen: false }" @if ($highlight) x-init="$el.scrollIntoView({ block: 'nearest', inline: 'center' })" @endif
                        :class="(menuOpen || {{ $highlight ? 'true' : 'false' }}) ? 'border-accent-normal' : 'border-neutral-dark'"
                        class="relative flex h-[500px] w-[300px] shrink-0 snap-start flex-col border-2 border-neutral-dark bg-neutral-normal sm:w-[387px]">
                        <div class="relative h-[271px] shrink-0 border-b-2 border-inherit sm:h-[348px]">
                            <img src="{{ $work->photo_url }}" alt="Foto {{ $work->title }}" width="774" height="700" loading="lazy" class="size-full object-cover">
                            <p class="absolute bottom-6 left-6 font-heading text-button leading-[1.2] font-medium" aria-label="Tahun {{ $work->year }}">
                                @foreach ($work->year_lines as $line)
                                    <span class="block" aria-hidden="true">{{ $line }}</span>
                                @endforeach
                            </p>
                        </div>
                        <x-admin.card-menu :edit-url="route('admin.works.edit', $work)" :delete-url="route('admin.works.destroy', $work)" :name="$work->title" />
                        <div class="px-6 pt-6">
                            <p class="truncate font-heading text-button leading-[1.2] font-medium">{{ $work->title }}</p>
                            <p class="mt-6 line-clamp-2 font-heading text-nav leading-[1.2]">{{ $work->description }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif

        <p class="mt-10 font-heading text-xl font-medium xl:mt-[38px] xl:text-button">
            Total Product: {{ $total }}
            @if ($search !== '')
                <span class="font-normal text-neutral-darker">({{ $works->count() }} cocok)</span>
            @endif
        </p>

        <x-admin.delete-dialog title="Apakah Kamu Yakin ingin menghapus Product Ini?" />
    </div>
@endsection
