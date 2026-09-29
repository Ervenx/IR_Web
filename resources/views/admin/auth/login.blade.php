{{-- Login admin: tidak ada di desain, disusun dari design system dan gaya form dashboard. --}}
@extends('layouts.admin')

@section('title', 'Login')
@section('guest', '')

@section('content')
    <div class="mx-auto w-full max-w-[590px] px-4 sm:px-6 xl:px-0">
        <div class="border-2 border-accent-normal bg-neutral-normal px-5 py-8 sm:px-10 sm:py-10">
            <div class="flex items-center gap-3">
                <img src="{{ Vite::asset('resources/images/logo-ir.png') }}" alt="Logo Lab IR" width="56" height="54" class="h-[54px] w-auto">
                <p class="font-body text-caption leading-[1.2]">
                    <span class="block font-bold">Information Retrieval</span>
                    <span class="mt-1 block">Laboratory · Institut Teknologi PLN</span>
                </p>
            </div>

            <h1 class="mt-8 font-heading text-[32px] font-medium leading-[1.2] text-primary-normal xl:text-judul">Login Admin</h1>
            <p class="mt-3 font-heading text-base leading-[1.2] xl:text-nav">Masuk untuk mengelola Creator dan Work.</p>

            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-6" novalidate>
                @csrf

                <div>
                    <label for="email" class="admin-label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                           class="admin-input mt-4 xl:mt-8 {{ $errors->has('email') ? 'border-red-700' : '' }}">
                    @error('email')
                        <p id="email-error" class="admin-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="admin-label">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                           @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                           class="admin-input mt-4 xl:mt-8 {{ $errors->has('password') ? 'border-red-700' : '' }}">
                    @error('password')
                        <p id="password-error" class="admin-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="admin-btn-submit">Masuk</button>
            </form>
        </div>
    </div>
@endsection
