{{-- Form tambah/update Creator (Figma 249-808, 250-899). --}}
@extends('layouts.admin')

@php
    $editing = $creator->exists;
    $isActive = (string) old('is_active', $creator->is_active ? '1' : '0');
@endphp

@section('title', $editing ? 'Update Creator' : 'Tambah Creator')

@section('content')
    <div class="mx-auto w-full max-w-[1200px] px-4 sm:px-6 xl:px-0">
        <a href="{{ route('admin.creators.index') }}" class="admin-btn-outline w-[114px] justify-between">
            <x-icon name="arrow-left" />
            <span class="flex-1 text-center">Back</span>
        </a>

        <h1 class="sr-only">{{ $editing ? 'Update Creator' : 'Tambah Creator' }}</h1>

        <form method="POST" enctype="multipart/form-data" novalidate class="mt-10"
              action="{{ $editing ? route('admin.creators.update', $creator) : route('admin.creators.store') }}">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            <div class="grid gap-8 lg:grid-cols-[692fr_488fr] lg:gap-5">
                <div class="space-y-8">
                    <div>
                        <label for="name" class="admin-label">Nama Lengkap Creator</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $creator->name) }}" maxlength="100" required
                               placeholder="Masukan Nama Lengkap Creator" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                               class="admin-input mt-4 xl:mt-8 @error('name') border-red-700 @enderror">
                        @error('name')
                            <p id="name-error" class="admin-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-8 sm:grid-cols-[285px_1fr] sm:gap-[102px]">
                        <div>
                            <label for="batch_year" class="admin-label">Angkatan Creator</label>
                            <input id="batch_year" name="batch_year" type="number" inputmode="numeric" min="2000" max="{{ now()->year }}" required
                                   value="{{ old('batch_year', $creator->batch_year) }}" placeholder="Contoh: {{ now()->year - 1 }}"
                                   @error('batch_year') aria-invalid="true" aria-describedby="batch_year-error" @enderror
                                   class="admin-input mt-4 xl:mt-8 @error('batch_year') border-red-700 @enderror">
                            @error('batch_year')
                                <p id="batch_year-error" class="admin-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <fieldset @error('is_active') aria-describedby="is_active-error" @enderror>
                            <legend class="admin-label">Asisten Aktif?</legend>
                            <div class="mt-4 flex h-[60px] items-center gap-10 xl:mt-8 xl:gap-[43px]">
                                @foreach (['1' => 'Iya', '0' => 'Tidak'] as $value => $text)
                                    <label class="flex cursor-pointer items-center gap-[13px] font-heading text-xl font-medium xl:text-[26.72px]">
                                        <input type="radio" name="is_active" value="{{ $value }}" @checked($isActive === (string) $value) class="peer sr-only">
                                        <span class="flex size-[30px] items-center justify-center border border-accent-normal bg-neutral-normal peer-checked:[&>svg]:block peer-focus-visible:outline-2 peer-focus-visible:outline-primary-normal">
                                            <x-icon name="x" class="hidden" />
                                        </span>
                                        {{ $text }}
                                    </label>
                                @endforeach
                            </div>
                            @error('is_active')
                                <p id="is_active-error" class="admin-error">{{ $message }}</p>
                            @enderror
                        </fieldset>
                    </div>

                    <x-admin.photo-input label="Foto Creator" :current="$editing ? $creator->photo_url : null" :required="! $editing" />
                </div>

                <x-admin.template-box file="template-creator.jpg" subject="Creator" />
            </div>

            <button type="submit" class="admin-btn-submit mt-12 xl:mt-[77px]">
                {{ $editing ? 'Update Creator' : 'Add New Creator' }}
                <x-icon name="{{ $editing ? 'check' : 'plus' }}" />
            </button>
        </form>
    </div>
@endsection
