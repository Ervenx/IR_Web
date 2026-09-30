{{-- Detail Work /pencapaian/{slug} (Figma 129-162 satu creator, 129-315 beberapa creator). --}}
@extends('layouts.app')

@section('title', $work->title)
@section('description', \Illuminate\Support\Str::limit(\Illuminate\Support\Str::squish($work->description), 155))
@section('og_type', 'article')
{{-- Placeholder SVG tidak didukung Open Graph, jadi pakai gambar default. --}}
@section('og_image', str_ends_with($work->photo_url, '.svg') ? asset('images/og-default.jpg') : $work->photo_url)

@section('content')
    <div class="mx-auto w-full max-w-[1200px] px-4 pt-12 sm:px-6 xl:px-0 xl:pt-20">
        <a href="{{ $backUrl }}"
           class="inline-flex h-[52px] items-center justify-center gap-2.5 border border-accent-normal bg-neutral-normal px-4 font-heading text-xl text-secondary-normal transition-colors hover:bg-accent-light-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-normal sm:w-[160px] xl:h-[61px] xl:text-button">
            <x-icon name="arrow-left" />
            Back
        </a>

        <article class="mt-8 xl:mt-10">
            {{-- Banner: latar template + foto work, tahun, kategori, judul, dan foto creator. --}}
            <div class="relative border-2 border-primary-normal bg-neutral-normal">
                <div class="relative h-[240px] overflow-hidden bg-cover bg-center sm:h-[380px] xl:h-[586px]"
                     style="background-image: url('{{ asset('templates/template-work.jpg') }}')">
                    {{-- Tepi kiri/kanan foto dipudarkan supaya menyatu dengan latar template yang sama. --}}
                    <img src="{{ $work->photo_url }}" alt="{{ $work->title }}" width="774" height="700"
                         class="absolute inset-y-0 left-1/2 h-full w-auto max-w-none -translate-x-1/2 [mask-image:linear-gradient(to_right,transparent,black_14%,black_86%,transparent)]">
                    <p class="absolute top-4 right-4 font-heading text-2xl leading-[1.2] font-bold xl:top-10 xl:right-10 xl:text-judul-card">
                        <span class="sr-only">Tahun {{ $work->year }}</span>
                        @foreach ($work->year_lines as $line)
                            <span class="block" aria-hidden="true">{{ $line }}</span>
                        @endforeach
                    </p>
                </div>

                <div class="flex flex-col gap-5 p-4 md:absolute md:inset-x-6 md:bottom-6 md:flex-row md:items-end md:justify-between md:p-0 xl:inset-x-10 xl:bottom-10">
                    <div class="flex min-w-0 flex-col items-start gap-3">
                        <span class="inline-flex h-10 items-center bg-accent-normal px-5 font-heading text-lg font-bold text-secondary-normal xl:h-[49px] xl:px-6 xl:text-[24px]">{{ $work->category }}</span>
                        <h1 class="bg-secondary-normal px-5 py-4 font-heading text-2xl leading-[1.2] font-bold text-neutral-normal xl:px-6 xl:py-[25px] xl:text-[33px]">{{ $work->title }}</h1>
                    </div>

                    @if ($work->creators->isNotEmpty())
                        <ul class="flex shrink-0 flex-wrap gap-3 xl:gap-[30px]" aria-label="Creator">
                            @foreach ($work->creators as $creator)
                                <li>
                                    <a href="{{ route('pencapaian.index', ['sort' => 'work', 'creator' => $creator->slug]) }}" title="{{ $creator->name }}"
                                       class="block size-16 border-2 border-accent-normal bg-neutral-normal transition-colors hover:border-primary-normal focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-normal xl:size-[88px]">
                                        <img src="{{ $creator->photo_url }}" alt="{{ $creator->name }}" width="570" height="570" loading="lazy" class="size-full object-cover">
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div class="-mt-0.5 space-y-[1.2em] border-2 border-primary-normal bg-neutral-normal p-5 font-heading text-base leading-[1.2] text-black sm:p-8 sm:text-justify xl:p-10 xl:text-button">
                @foreach ($paragraphs as $paragraph)
                    {{-- Input admin: di-escape dulu, baru baris baru diubah jadi <br>. --}}
                    <p>{!! nl2br(e($paragraph)) !!}</p>
                @endforeach
            </div>
        </article>
    </div>
@endsection
