{{-- Home (Figma 77-34). Konten di config/home.php, tiap section di pages/home/*. --}}
@extends('layouts.app')

@section('title', config('home.meta.title'))
@section('description', config('home.meta.description'))
{{-- Tiap section punya latar sendiri (hero bergambar, Visi & Misi biru muda). --}}
@section('plain_background', '')

@section('content')
    @include('pages.home.hero')
    @include('pages.home.visi-misi')
    @include('pages.home.program')
    @include('pages.home.mata-kuliah')
    @include('pages.home.tools')
@endsection
