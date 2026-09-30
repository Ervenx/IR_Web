{{-- Area unggah foto: klik atau seret file, dengan preview (Figma 249-808 / 429-1029). --}}
@props(['label', 'current' => null, 'required' => false])

@php($invalid = $errors->has('photo'))

<div x-data="photoInput(@js($current))">
    <label for="photo" class="admin-label">{{ $label }}</label>

    <label @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false" @drop.prevent="drop($event)"
           :class="dragging && 'bg-accent-light'"
           class="mt-4 flex min-h-[148px] cursor-pointer flex-col items-center justify-center gap-3 border bg-neutral-normal px-4 py-6 text-center focus-within:outline-2 focus-within:outline-primary-normal xl:mt-8 xl:min-h-[178px] {{ $invalid ? 'border-red-700' : 'border-accent-normal' }}">
        <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" x-ref="input"
               @change="pick($event.target.files)" @if ($required) required @endif
               @if ($invalid) aria-invalid="true" aria-describedby="photo-error" @endif>

        <img x-show="preview" x-cloak :src="preview" alt="Preview foto" width="112" height="112" class="size-28 border border-accent-normal object-cover">

        <span x-show="! preview" class="flex flex-col items-center gap-2.5 text-neutral-dark-active">
            <x-icon name="upload" />
            <span class="font-body text-caption">Seret file atau klik untuk unggah</span>
        </span>

        <span x-show="fileName" x-cloak class="inline-flex max-w-full items-center gap-4 border border-primary-normal px-2.5 py-2.5 font-body text-caption">
            <x-icon name="image" />
            <span class="truncate" x-text="fileName"></span>
        </span>

        <span x-show="preview && ! fileName" x-cloak class="font-body text-sm text-neutral-dark-active">Klik atau seret untuk mengganti foto</span>
        <span class="font-body text-xs text-neutral-dark-active">JPG, PNG, atau WebP, maks. 2 MB</span>
    </label>

    @error('photo')
        <p id="photo-error" class="admin-error">{{ $message }}</p>
    @enderror
    @if ($errors->any() && ! $invalid)
        <p class="mt-2 font-body text-sm text-neutral-darker">Kalau tadi sudah memilih foto, pilih ulang sebelum menyimpan.</p>
    @endif
</div>
