{{-- Dashboard Creator (Figma 247-178, state: 250-1053, 250-1459, 250-1564, 249-731). --}}
@extends('layouts.admin')

@section('title', 'Creator')

@section('content')
    <div x-data="{ deleting: null }" class="mx-auto w-full max-w-[1200px] px-4 sm:px-6 xl:px-0">
        <x-admin.page-header title="Tambah Creator" :search-url="route('admin.creators.index')" :create-url="route('admin.creators.create')"
                             :search="$search" search-label="Cari creator berdasarkan nama">
            Di halaman sini kita bisa tambahkan Creator dari teman-teman Asisten aktif, maupun Non-aktif
        </x-admin.page-header>

        @if ($creators->isEmpty())
            <p class="mt-14 border-2 border-dashed border-neutral-dark bg-neutral-normal px-6 py-10 text-center font-heading text-lg xl:mt-20">
                {{ $search === '' ? 'Belum ada creator. Tambahkan lewat tombol "Add New".' : 'Tidak ada creator yang cocok.' }}
            </p>
        @else
            <ul class="mt-10 flex snap-x gap-5 overflow-x-auto pb-4 xl:mt-20" aria-label="Daftar creator">
                @foreach ($creators as $creator)
                    @php($highlight = session('highlight') === $creator->id)
                    <li x-data="{ menuOpen: false }" @if ($highlight) x-init="$el.scrollIntoView({ block: 'nearest', inline: 'center' })" @endif
                        :class="(menuOpen || {{ $highlight ? 'true' : 'false' }}) ? 'border-accent-normal' : 'border-neutral-dark'"
                        class="relative flex h-[436px] w-[285px] shrink-0 snap-start flex-col border-2 border-neutral-dark bg-neutral-normal">
                        <img src="{{ $creator->photo_url }}" alt="Foto {{ $creator->name }}" width="570" height="570" loading="lazy"
                             class="h-[281px] w-full border-b-2 border-inherit object-cover">
                        <x-admin.card-menu :edit-url="route('admin.creators.edit', $creator)" :delete-url="route('admin.creators.destroy', $creator)" :name="$creator->name" />
                        <div class="px-6 pt-6">
                            <p class="line-clamp-2 min-h-[60px] font-heading text-button leading-[1.2] font-medium">{{ $creator->name }}</p>
                            <p class="mt-[19px] font-heading text-nav leading-[1.2]">{{ $creator->short_status_label }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif

        <p class="mt-10 font-heading text-xl font-medium xl:mt-[75px] xl:text-button">
            Total Creator: {{ $total }}
            @if ($search !== '')
                <span class="font-normal text-neutral-darker">({{ $creators->count() }} cocok)</span>
            @endif
        </p>

        <x-admin.delete-dialog title="Apakah Kamu Yakin ingin menghapus Creator Ini?" />
    </div>
@endsection
