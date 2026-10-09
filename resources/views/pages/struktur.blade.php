{{-- Struktur (Figma 77-341). Konten di config/struktur.php. --}}
@extends('layouts.app')

@php($s = config('struktur'))

@section('title', $s['meta']['title'])
@section('description', $s['meta']['description'])

@section('content')
    <div class="mx-auto w-full max-w-[1200px] px-4 pt-12 sm:px-6 xl:px-0 xl:pt-20">
        <header class="flex flex-col items-center text-center">
            <x-section-badge>{{ $s['badge'] }}</x-section-badge>
            <h1 class="mt-4 font-heading text-[32px] leading-[1.2] font-medium text-primary-normal md:text-[40px] xl:mt-5 xl:text-judul">{{ $s['title'] }}</h1>
            <p class="mt-4 max-w-[480px] font-heading text-base leading-[1.2] xl:mt-5 xl:text-nav">{{ $s['subtitle'] }}</p>
        </header>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 xl:mt-[60px]">
            {{-- Panel "Meet Our Team": foto bersama + gradasi (Figma 77-342, 90-121). --}}
            <section aria-labelledby="meet-our-team" class="@container">
                <div class="relative isolate aspect-square overflow-hidden border-3 border-accent-normal">
                    <img src="{{ asset($s['tim']['photo']) }}" alt="Foto bersama tim Laboratorium Information Retrieval" width="1180" height="1180" loading="lazy"
                         class="absolute inset-0 -z-10 size-full object-cover">
                    <div class="absolute inset-0 -z-10 bg-[linear-gradient(218.57deg,rgba(79,184,212,0.6)_1.86%,rgba(29,80,105,0.6)_54.25%)]" aria-hidden="true"></div>

                    <h2 id="meet-our-team" class="absolute top-[3.9%] left-[4.07%] font-heading text-[18.62cqw] leading-[1.2] font-bold text-neutral-normal">
                        Meet Our<br>
                        Team<x-icon name="mouse-pointer" class="ml-[3%] inline-block size-[13.2cqw] rotate-[6.78deg] align-[-0.1em]" />
                    </h2>

                    <div class="absolute right-[4.07%] bottom-[5.6%] text-right font-heading leading-[1.2] text-neutral-normal">
                        <p class="text-[6.61cqw] font-bold">{{ $s['tim']['caption'] }}</p>
                        <p class="mt-[1.5cqw] flex items-center justify-end gap-[3cqw] text-[4.24cqw] font-medium">
                            <x-icon name="monitor" class="size-[6.6cqw] -rotate-[3.52deg]" />
                            <span><span class="sr-only">Tahun ajaran </span>{{ $s['tim']['tahun_ajaran'] }}</span>
                        </p>
                    </div>
                </div>
            </section>

            <x-struktur.card :person="$s['kepala']" :periode="$s['periode']" variant="kepala" />
        </div>

        <section aria-labelledby="pengurus-judul" class="mt-5">
            <h2 id="pengurus-judul" class="sr-only">Pengurus Laboratorium</h2>
            <ul class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($s['pengurus'] as $person)
                    <li><x-struktur.card :person="$person" :periode="$s['periode']" /></li>
                @endforeach
            </ul>
        </section>

        {{-- Member baru: 4 per baris di desktop (seperti susunan di Figma), baris terakhir rata tengah di layar lebih kecil. --}}
        <section aria-labelledby="member-judul" class="mt-16 xl:mt-24">
            <h2 id="member-judul" class="text-center font-heading text-[28px] leading-[1.2] font-bold text-primary-normal md:text-[36px] xl:text-judul">{{ $s['new_members']['title'] }}</h2>
            <ul class="mt-8 flex flex-wrap justify-center gap-5 xl:mt-10">
                @foreach ($s['new_members']['members'] as $person)
                    <li class="w-full sm:w-[calc((100%-1.25rem)/2)] lg:w-[calc((100%-2.5rem)/3)] xl:w-[calc((100%-3.75rem)/4)]">
                        <x-struktur.card :person="$person" :periode="$s['periode']" />
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
@endsection
