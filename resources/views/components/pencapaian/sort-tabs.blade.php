{{-- "Sort By:" Work / Creator (Figma 122-370). Tombol aktif: gradasi accent -> primary. --}}
@props(['sort'])

@php
    $tabs = ['work' => 'Work', 'creator' => 'Creator'];
    $base = 'flex h-[52px] w-full items-center justify-center p-2.5 font-heading text-xl leading-[1.2] transition-colors sm:w-[150px] xl:h-[61px] xl:text-button';
@endphp

<nav aria-label="Urutkan pencapaian" {{ $attributes->class('flex flex-col items-stretch gap-3 sm:items-end xl:gap-5') }}>
    <p class="font-heading text-xl leading-[1.2] font-medium sm:text-right xl:text-button">Sort By:</p>
    <div class="grid grid-cols-2 gap-3 sm:flex sm:gap-[29px]">
        @foreach ($tabs as $value => $label)
            @if ($sort === $value)
                <a href="{{ route('pencapaian.index', ['sort' => $value]) }}" aria-current="page"
                   class="{{ $base }} bg-[linear-gradient(-55.32deg,var(--color-accent-normal)_0%,var(--color-primary-normal)_100%)] text-neutral-normal focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-normal">{{ $label }}</a>
            @else
                <a href="{{ route('pencapaian.index', ['sort' => $value]) }}"
                   class="{{ $base }} border border-accent-normal bg-neutral-normal text-secondary-normal hover:bg-accent-light-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-normal">{{ $label }}</a>
            @endif
        @endforeach
    </div>
</nav>
