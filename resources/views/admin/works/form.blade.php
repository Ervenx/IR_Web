{{-- Form tambah/update Work "Product" (Figma 429-781, 429-1029, 469-228). --}}
@extends('layouts.admin')

@php
    $editing = $work->exists;
    // Old input masih berisi dropdown kosong; dirapatkan seperti di WorkRequest supaya indeksnya
    // sama dengan pesan error per dropdown (creators.N).
    $selected = array_values(array_filter(
        (array) old('creators', $work->creators->pluck('id')->all()),
        fn ($id) => $id !== null && $id !== '',
    ));
    $creatorErrors = collect($errors->get('creators.*'))
        ->mapWithKeys(fn ($messages, $key) => [(int) \Illuminate\Support\Str::after($key, 'creators.') => $messages[0]])
        ->all();
    $firstError = $errors->first('creators') ?: ($creatorErrors[0] ?? null);
@endphp

@section('title', $editing ? 'Update Product' : 'Tambah Product')

@section('content')
    <div class="mx-auto w-full max-w-[1200px] px-4 sm:px-6 xl:px-0">
        <a href="{{ route('admin.works.index') }}" class="admin-btn-outline w-[114px] justify-between">
            <x-icon name="arrow-left" />
            <span class="flex-1 text-center">Back</span>
        </a>

        <h1 class="sr-only">{{ $editing ? 'Update Product' : 'Tambah Product' }}</h1>

        <form method="POST" enctype="multipart/form-data" novalidate class="mt-10"
              action="{{ $editing ? route('admin.works.update', $work) : route('admin.works.store') }}">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            <div class="grid gap-8 md:grid-cols-2 md:gap-x-5">
                <div>
                    <label for="title" class="admin-label">Judul Product</label>
                    <input id="title" name="title" type="text" value="{{ old('title', $work->title) }}" maxlength="150" required
                           placeholder="Masukan Judul Product" @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
                           class="admin-input mt-4 xl:mt-8 @error('title') border-red-700 @enderror">
                    @error('title')
                        <p id="title-error" class="admin-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="admin-label">Deskripsi Singkat Product</label>
                    {{-- Tinggi awal sama dengan input lain, lalu memanjang mengikuti isi (bisa beberapa paragraf). --}}
                    <textarea id="description" name="description" rows="1" required placeholder="Masukan Deskripsi Product"
                              x-data="{ resize() { $el.style.height = 'auto'; $el.style.height = Math.max(60, $el.scrollHeight + 2) + 'px' } }"
                              x-init="resize()" @input="resize()"
                              @error('description') aria-invalid="true" aria-describedby="description-error" @enderror
                              class="admin-input mt-4 h-auto max-h-[480px] min-h-[60px] resize-y py-[18px] xl:mt-8 @error('description') border-red-700 @enderror">{{ old('description', $work->description) }}</textarea>
                    @error('description')
                        <p id="description-error" class="admin-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category" class="admin-label">Kategori</label>
                    <input id="category" name="category" type="text" list="category-options" value="{{ old('category', $work->category) }}" maxlength="50" required
                           placeholder="Tambah Kategori Product" autocomplete="off" @error('category') aria-invalid="true" aria-describedby="category-error" @enderror
                           class="admin-input mt-4 xl:mt-8 @error('category') border-red-700 @enderror">
                    <datalist id="category-options">
                        @foreach ($categories as $category)
                            <option value="{{ $category }}"></option>
                        @endforeach
                    </datalist>
                    @error('category')
                        <p id="category-error" class="admin-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="year" class="admin-label">Tahun Terbit / Pelaksanaan</label>
                    <input id="year" name="year" type="number" inputmode="numeric" min="2000" max="{{ now()->year + 1 }}" required
                           value="{{ old('year', $work->year) }}" placeholder="Masukan Tahun Terbit Product"
                           @error('year') aria-invalid="true" aria-describedby="year-error" @enderror
                           class="admin-input mt-4 xl:mt-8 @error('year') border-red-700 @enderror">
                    @error('year')
                        <p id="year-error" class="admin-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pilih Creator: dropdown pertama + dropdown tambahan saat "Lebih dari Satu?" dicentang. --}}
                <div class="md:col-span-2" x-data="creatorPicker(@js($selected), @js($creatorErrors), @js((bool) old('multiple')))">
                    <div class="grid gap-8 md:grid-cols-2 md:gap-x-5">
                        <div>
                            <label for="creator-0" class="admin-label">Pilih Creator</label>
                            <div class="relative mt-4 xl:mt-8">
                                <select id="creator-0" name="creators[0]" x-model="rows[0].id" required
                                        @if ($firstError) aria-invalid="true" aria-describedby="creator-0-error" @endif
                                        class="admin-input appearance-none pr-12 {{ $firstError ? 'border-red-700' : '' }}">
                                    <option value="">Pilih Creator</option>
                                    @foreach ($creators as $creator)
                                        <option value="{{ $creator->id }}">{{ $creator->name }} ({{ $creator->batch_year }})</option>
                                    @endforeach
                                </select>
                                <x-icon name="chevron-down" class="pointer-events-none absolute top-1/2 right-4 size-[21px] -translate-y-1/2" />
                            </div>
                            @if ($firstError)
                                <p id="creator-0-error" class="admin-error">{{ $firstError }}</p>
                            @endif
                        </div>

                        <div class="flex md:items-end">
                            <label class="flex cursor-pointer items-center gap-[26px] md:h-[60px]">
                                <input type="checkbox" name="multiple" value="1" x-model="multiple" class="peer sr-only">
                                <span class="flex size-[30px] shrink-0 items-center justify-center border border-neutral-darker bg-neutral-normal peer-checked:[&>svg]:block peer-focus-visible:outline-2 peer-focus-visible:outline-primary-normal">
                                    <x-icon name="check" class="hidden" />
                                </span>
                                <span class="font-heading text-xl leading-[1.2] font-medium xl:text-[26.72px]">Lebih dari Satu?</span>
                            </label>
                        </div>

                        <template x-for="(row, i) in rows.slice(1)" :key="row.key">
                            <div>
                                <label :for="`creator-${i + 1}`" class="admin-label">
                                    Pilih Creator <span class="sr-only" x-text="`ke-${i + 2}`"></span>
                                </label>
                                <div class="mt-4 flex gap-2 xl:mt-8">
                                    <div class="relative flex-1">
                                        <select :id="`creator-${i + 1}`" :name="`creators[${i + 1}]`" x-model="row.id"
                                                :aria-invalid="errors[i + 1] ? 'true' : null"
                                                :class="errors[i + 1] && 'border-red-700'" class="admin-input appearance-none pr-12">
                                            <option value="">Pilih Creator</option>
                                            @foreach ($creators as $creator)
                                                <option value="{{ $creator->id }}">{{ $creator->name }} ({{ $creator->batch_year }})</option>
                                            @endforeach
                                        </select>
                                        <x-icon name="chevron-down" class="pointer-events-none absolute top-1/2 right-4 size-[21px] -translate-y-1/2" />
                                    </div>
                                    <button type="button" @click="remove(i + 1)"
                                            class="flex h-[60px] w-[60px] shrink-0 items-center justify-center border border-accent-normal bg-neutral-normal text-neutral-darker hover:text-[#9C0C0C] focus-visible:outline-2 focus-visible:outline-primary-normal">
                                        <span class="sr-only" x-text="`Hapus pilihan creator ke-${i + 2}`"></span>
                                        <x-icon name="x" />
                                    </button>
                                </div>
                                <p x-show="errors[i + 1]" x-text="errors[i + 1]" class="admin-error"></p>
                            </div>
                        </template>

                        <div x-show="multiple" x-cloak class="md:col-span-2">
                            <button type="button" @click="add()" class="admin-btn-outline">
                                <x-icon name="plus" />
                                Tambah Creator
                            </button>
                        </div>
                    </div>
                </div>

                <x-admin.photo-input label="Foto Product" :current="$editing ? $work->photo_url : null" :required="! $editing" />

                <x-admin.template-box file="template-work.jpg" subject="Product" layout="side" />
            </div>

            <button type="submit" class="admin-btn-submit mt-12 rounded-[10px] xl:mt-[65px]">
                {{ $editing ? 'Update Product' : 'Add New Product' }}
                <x-icon name="{{ $editing ? 'check' : 'plus' }}" />
            </button>
        </form>
    </div>
@endsection
