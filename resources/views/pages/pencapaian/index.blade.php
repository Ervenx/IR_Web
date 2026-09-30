{{-- /pencapaian: sort Work (Figma 122-370), sort Creator (202-60), dan filter karya per creator. --}}
@extends('layouts.app')

@php
    // Judul & canonical unik per varian: tab, filter creator, dan nomor halaman.
    $paginator = $sort === 'creator' ? $creators : $works;
    $page = $paginator->currentPage();
    $pageSuffix = $page > 1 ? " (Halaman {$page})" : '';
    $canonicalQuery = array_filter([
        'creator' => $creator?->slug,
        'sort' => $sort === 'creator' ? 'creator' : null,
        'page' => $page > 1 ? $page : null,
    ]);
@endphp

@section('canonical', route('pencapaian.index', $canonicalQuery))

@if ($creator)
    @section('full_title', "Karya {$creator->name}{$pageSuffix} — Lab IR")
    @section('description', "Karya {$creator->name} ({$creator->status_label}) di Laboratorium Information Retrieval, Institut Teknologi PLN.")
@elseif ($sort === 'creator')
    @section('title', "Creator Pencapaian{$pageSuffix}")
    @section('description', 'Para creator di balik pencapaian Laboratorium Information Retrieval ITPLN: asisten lab aktif dan alumni beserta jumlah karyanya.')
@else
    @section('title', "Pencapaian{$pageSuffix}")
    @section('description', 'Pencapaian Laboratorium Information Retrieval ITPLN: publikasi dan perlombaan dari tim asisten lab, serta para creator di baliknya.')
@endif

@section('content')
    <div class="mx-auto w-full max-w-[1200px] px-4 pt-12 sm:px-6 xl:px-0 xl:pt-20">
        <x-section-badge>Pencapaian Kami</x-section-badge>
        <h1 class="mt-4 font-heading text-[32px] leading-[1.2] font-medium text-primary-normal md:text-[40px] xl:mt-5 xl:text-judul">Achievement Section</h1>
        <p class="mt-4 max-w-[643px] font-heading text-base leading-[1.2] xl:mt-5 xl:text-nav">
            Berikut Beberapa Pencapaian Lab kami, mulai dari perlombaan hingga publikasi yang bisa teman-teman baca
        </p>

        <x-pencapaian.sort-tabs :sort="$sort" class="mt-8 xl:mt-[30px]" />

        @if ($creator)
            {{-- Panel profil saat filter karya per creator aktif. --}}
            <section aria-labelledby="profil-creator" class="mt-8 flex flex-col gap-5 border-2 border-primary-normal bg-neutral-normal p-4 sm:flex-row sm:items-center sm:p-6 xl:mt-[42px]">
                <img src="{{ $creator->photo_url }}" alt="{{ $creator->name }}" width="570" height="570" loading="lazy"
                     class="size-28 shrink-0 border-2 border-accent-normal object-cover sm:size-[140px]">
                <div class="min-w-0 flex-1">
                    <p class="font-body text-caption text-neutral-darker">Karya dari</p>
                    <h2 id="profil-creator" class="mt-1 font-heading text-2xl leading-[1.2] font-medium xl:text-judul-card">{{ $creator->name }}</h2>
                    <div class="mt-3 flex flex-wrap items-center gap-3">
                        <span class="font-heading text-base xl:text-nav">{{ $creator->status_label }}</span>
                        <span class="rounded-[5px] bg-secondary-normal px-2.5 py-1 font-heading text-caption font-medium text-neutral-normal">{{ $creator->works_count }} Karya</span>
                    </div>
                </div>
                <a href="{{ route('pencapaian.index', ['sort' => 'work']) }}"
                   class="inline-flex h-[52px] shrink-0 items-center justify-center gap-2.5 border border-accent-normal bg-neutral-normal px-4 font-heading text-lg text-secondary-normal transition-colors hover:bg-accent-light-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-normal xl:h-[61px] xl:text-button">
                    <x-icon name="arrow-left" />
                    Lihat Semua Karya
                </a>
            </section>
        @endif

        @if ($sort === 'creator')
            <h2 class="sr-only">Daftar creator</h2>
            @if ($creators->isEmpty())
                <x-pencapaian.empty class="mt-8 xl:mt-[42px]">Belum ada creator yang ditampilkan.</x-pencapaian.empty>
            @else
                <ul class="mt-8 grid grid-cols-2 gap-3 sm:gap-5 xl:mt-[42px] xl:grid-cols-4 xl:gap-y-[50px]">
                    @foreach ($creators as $item)
                        <li><x-pencapaian.creator-card :creator="$item" /></li>
                    @endforeach
                </ul>
                {{ $creators->onEachSide(1)->links('partials.pagination') }}
            @endif
        @else
            <h2 class="sr-only">{{ $creator ? "Karya {$creator->name}" : 'Daftar karya' }}</h2>
            @if ($works->isEmpty())
                <x-pencapaian.empty class="mt-8 xl:mt-[42px]">
                    {{ $creator ? 'Belum ada karya dari creator ini.' : 'Belum ada karya yang ditampilkan.' }}
                </x-pencapaian.empty>
            @else
                <ul class="mt-8 grid gap-5 md:grid-cols-2 xl:mt-[42px] xl:grid-cols-3 xl:gap-x-[19px] xl:gap-y-[50px]">
                    @foreach ($works as $work)
                        <li><x-pencapaian.work-card :work="$work" /></li>
                    @endforeach
                </ul>
                {{ $works->onEachSide(1)->links('partials.pagination') }}
            @endif
        @endif
    </div>
@endsection
