{{--
    Template Background Foto: preview + tombol Download file di public/templates.
    $layout "stacked" (form creator: preview lebar, catatan & tombol di bawah) atau "side" (form work).
--}}
@props(['file', 'subject', 'layout' => 'stacked'])

@php
    $url = asset("templates/{$file}");
    $size = @getimagesize(public_path("templates/{$file}")) ?: [1, 1];
    $note = "Pastikan Download Template, dan sesuaikan dengan Foto {$subject}";
@endphp

<div>
    <p class="admin-label">Template Background Foto</p>

    @if ($layout === 'stacked')
        <img src="{{ $url }}" alt="Template latar foto {{ strtolower($subject) }}" width="{{ $size[0] }}" height="{{ $size[1] }}" loading="lazy"
             class="mt-4 aspect-[488/281] w-full border-2 border-secondary-normal object-cover xl:mt-8">
        <div class="mt-8 flex items-end justify-between gap-6 xl:mt-[66px]">
            <p class="max-w-[183px] font-heading text-base leading-[1.2] font-medium xl:text-[18.96px]">{{ $note }}</p>
            <a href="{{ $url }}" download class="admin-btn-dark w-[183px] shrink-0">
                <x-icon name="download" />
                <span class="flex-1 text-center">Download</span>
            </a>
        </div>
    @else
        <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:gap-[15px] md:flex-col xl:mt-8 xl:flex-row">
            <img src="{{ $url }}" alt="Template latar foto {{ strtolower($subject) }}" width="{{ $size[0] }}" height="{{ $size[1] }}" loading="lazy"
                 class="aspect-[285/178] w-full shrink-0 border-2 border-secondary-normal object-cover sm:w-[285px] md:w-full xl:w-[285px]">
            <div class="flex flex-col justify-between gap-4">
                <p class="font-heading text-base leading-[1.2] font-medium xl:text-[18.96px]">{{ $note }}</p>
                <a href="{{ $url }}" download class="admin-btn-dark w-[183px]">
                    <x-icon name="download" />
                    <span class="flex-1 text-center">Download</span>
                </a>
            </div>
        </div>
    @endif
</div>
