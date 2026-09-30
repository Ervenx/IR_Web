{{-- Navbar publik (Figma: node 77-35 Home, 122-462 Pencapaian). Menu aktif = blok primary setinggi navbar. --}}
@php
    // Lebar tiap menu di desktop mengikuti frame Figma.
    $menu = [
        ['label' => 'Home', 'route' => 'home', 'active' => 'home', 'width' => 'xl:w-[116px]'],
        ['label' => 'Belajar', 'route' => 'belajar', 'active' => 'belajar', 'width' => 'xl:w-[88px]'],
        ['label' => 'Struktur', 'route' => 'struktur', 'active' => 'struktur', 'width' => 'xl:w-[101px]'],
        ['label' => 'Pencapaian', 'route' => 'pencapaian.index', 'active' => 'pencapaian.*', 'width' => 'xl:w-[148px]'],
    ];
@endphp

<header x-data="{ open: false }" @keydown.escape.window="open = false" class="relative z-40 border-b-2 border-secondary-normal bg-neutral-normal">
    <div class="mx-auto flex h-[72px] w-full max-w-[1200px] items-center gap-3 px-4 sm:px-6 xl:h-[100px] xl:px-0">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5 xl:gap-3 xl:p-2.5">
            <img src="{{ Vite::asset('resources/images/logo-ir.png') }}" alt="Logo Lab IR" width="56" height="54" class="h-10 w-auto shrink-0 xl:h-[54px]">
            <span class="min-w-0 font-body text-xs leading-[1.2] xl:text-caption">
                <span class="block font-bold">Information Retrieval</span>
                <span class="mt-1 block">Laboratory · Institut Teknologi PLN</span>
            </span>
        </a>

        {{-- Desktop --}}
        <nav aria-label="Menu utama" class="ml-auto hidden h-full items-stretch xl:flex">
            @foreach ($menu as $item)
                @php($isActive = request()->routeIs($item['active']))
                <a href="{{ route($item['route']) }}" @if ($isActive) aria-current="page" @endif
                   class="flex items-center justify-center p-2.5 font-heading text-nav font-medium {{ $item['width'] }} {{ $isActive ? 'bg-primary-normal-hover text-neutral-normal' : 'text-secondary-normal hover:bg-primary-light-hover' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="ml-auto flex items-center xl:ml-0">
            <a href="{{ config('lab.external_login_url') }}"
               class="hidden h-14 w-[102px] items-center justify-center border-3 border-primary-normal p-2.5 font-heading text-button font-medium text-secondary-normal transition-colors hover:bg-primary-light-hover active:bg-primary-light-active xl:ml-[58px] xl:flex">
                Login
            </a>

            <button type="button" class="flex size-11 items-center justify-center text-secondary-normal hover:bg-primary-light-hover xl:hidden"
                    @click="open = ! open" :aria-expanded="open.toString()" aria-expanded="false" aria-controls="menu-mobile">
                <span class="sr-only" x-text="open ? 'Tutup menu' : 'Buka menu'">Buka menu</span>
                <svg x-show="! open" class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" /></svg>
                <svg x-show="open" x-cloak class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" /></svg>
            </button>
        </div>
    </div>

    {{-- Mobile --}}
    <nav id="menu-mobile" aria-label="Menu utama" x-show="open" x-cloak x-transition.opacity
         @click.outside="open = false"
         class="absolute inset-x-0 top-full border-b-2 border-secondary-normal bg-neutral-normal xl:hidden">
        <ul class="mx-auto max-w-[1200px] px-4 py-2 sm:px-6">
            @foreach ($menu as $item)
                @php($isActive = request()->routeIs($item['active']))
                <li>
                    <a href="{{ route($item['route']) }}" @if ($isActive) aria-current="page" @endif
                       class="flex h-12 items-center px-4 font-heading text-lg font-medium {{ $isActive ? 'bg-primary-normal-hover text-neutral-normal' : 'text-secondary-normal hover:bg-primary-light-hover' }}">
                        {{ $item['label'] }}
                    </a>
                </li>
            @endforeach
            <li class="py-3">
                <a href="{{ config('lab.external_login_url') }}"
                   class="flex h-12 items-center justify-center border-3 border-primary-normal font-heading text-xl font-medium text-secondary-normal hover:bg-primary-light-hover active:bg-primary-light-active">
                    Login
                </a>
            </li>
        </ul>
    </nav>
</header>
