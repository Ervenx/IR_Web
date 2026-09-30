{{-- 404 memakai layout publik (navbar, Contact Us, footer). Untuk URL tanpa rute, Route::fallback memastikan sesi aktif. --}}
@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan')
@section('description', 'Halaman yang Anda cari tidak ada di website Laboratorium Information Retrieval ITPLN.')
@section('robots', 'noindex')

@section('content')
    <div class="mx-auto flex w-full max-w-[1200px] flex-col items-center px-4 pt-16 pb-8 text-center sm:px-6 xl:px-0 xl:pt-24">
        <x-section-badge>Error 404</x-section-badge>
        <h1 class="mt-5 font-heading text-[32px] leading-[1.2] font-bold text-primary-normal md:text-[40px] xl:text-judul">Halaman tidak ditemukan</h1>
        <p class="mt-4 max-w-[640px] font-heading text-base leading-[1.2] xl:text-nav">
            Alamat yang Anda buka mungkin salah ketik, atau halamannya sudah dipindahkan.
        </p>
        <a href="{{ route('home') }}"
           class="mt-8 inline-flex h-[52px] items-center justify-center gap-2.5 bg-primary-normal px-6 font-heading text-xl text-neutral-normal transition-colors hover:bg-primary-normal-hover active:bg-primary-normal-active xl:h-[61px] xl:text-button">
            <x-icon name="arrow-left" />
            Kembali ke Home
        </a>
    </div>
@endsection
