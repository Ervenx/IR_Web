{{-- Header dashboard: judul, deskripsi, Search (GET ?q) dan tombol "Add New +" (Figma 247-178). --}}
@props(['title', 'searchUrl', 'createUrl', 'search' => '', 'searchLabel' => 'Cari'])

<div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
    <div>
        <h1 class="font-heading text-[32px] font-medium leading-[1.2] text-primary-normal md:text-[40px] xl:text-judul">{{ $title }}</h1>
        <p class="mt-3 max-w-[643px] font-heading text-base leading-[1.2] xl:mt-5 xl:text-nav">{{ $slot }}</p>
    </div>

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center xl:gap-6">
        <form method="GET" action="{{ $searchUrl }}" role="search" class="flex h-[61px] items-center border border-secondary-normal bg-neutral-normal focus-within:outline-2 focus-within:outline-primary-normal sm:w-[281px]">
            <label for="search" class="sr-only">{{ $searchLabel }}</label>
            <input id="search" type="search" name="q" value="{{ $search }}" placeholder="Search"
                   class="h-full min-w-0 flex-1 bg-transparent pl-6 font-heading text-xl text-secondary-normal placeholder:text-secondary-normal focus:outline-none xl:text-button">
            <button type="submit" class="flex h-full items-center px-6 text-secondary-normal hover:text-primary-normal">
                <span class="sr-only">Cari</span>
                <x-icon name="search" />
            </button>
        </form>

        <a href="{{ $createUrl }}" class="flex h-[61px] items-center justify-center gap-2.5 bg-accent-dark-hover p-2.5 font-heading text-xl text-neutral-normal transition-colors hover:bg-accent-dark-active active:bg-accent-darker sm:w-[183px] xl:text-button">
            Add New
            <x-icon name="plus" />
        </a>
    </div>
</div>

@if ($search !== '')
    <p class="mt-6 font-heading text-base">
        Hasil pencarian "<span class="font-medium">{{ $search }}</span>".
        <a href="{{ $searchUrl }}" class="text-primary-normal-hover underline hover:text-primary-dark">Hapus pencarian</a>
    </p>
@endif
