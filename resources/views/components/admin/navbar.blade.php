{{-- Navbar admin (Figma: "Navbar Dashboard creator", node 249:706). --}}
@php
    $menu = [
        ['label' => 'Creator', 'route' => 'admin.creators.index', 'active' => 'admin.creators.*'],
        ['label' => 'Work', 'route' => 'admin.works.index', 'active' => 'admin.works.*'],
    ];
@endphp

<header class="relative z-40 border-b-2 border-secondary-normal bg-neutral-normal">
    <div class="mx-auto flex h-[72px] w-full max-w-[1200px] items-center gap-2 px-4 sm:px-6 xl:h-[100px] xl:px-0">
        <a href="{{ route('admin.creators.index') }}" class="flex min-w-0 items-center gap-2.5 xl:gap-3 xl:p-2.5">
            <img src="{{ Vite::asset('resources/images/logo-ir.png') }}" alt="Logo Lab IR" width="56" height="54" class="h-10 w-auto shrink-0 xl:h-[54px]">
            <span class="hidden min-w-0 font-body text-xs leading-[1.2] sm:block xl:text-caption">
                <span class="block font-bold">Information Retrieval</span>
                <span class="mt-1 block">Laboratory · Institut Teknologi PLN</span>
            </span>
        </a>

        <nav aria-label="Menu admin" class="ml-auto flex h-full items-stretch">
            @foreach ($menu as $item)
                @php($isActive = request()->routeIs($item['active']))
                <a href="{{ route($item['route']) }}" @if ($isActive) aria-current="page" @endif
                   class="flex items-center justify-center px-3 font-heading text-base font-medium sm:w-[101px] sm:px-2.5 sm:text-nav {{ $isActive ? 'bg-primary-normal-hover text-neutral-normal' : 'text-secondary-normal hover:bg-primary-light-hover' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false" class="relative ml-2 sm:ml-6 xl:ml-[114px]">
            <button type="button" @click="open = ! open" :aria-expanded="open.toString()" aria-expanded="false" aria-controls="menu-admin"
                    class="flex items-center gap-[7px] p-2.5 font-heading text-base font-medium text-neutral-darker hover:text-secondary-normal xl:text-[17.66px]">
                Admin
                <x-icon name="chevron-down" class="size-[21px] transition-transform" ::class="open && 'rotate-180'" />
            </button>

            <div id="menu-admin" x-show="open" x-cloak x-transition.opacity
                 class="absolute right-0 top-full mt-2 w-56 rounded-[10px] border border-neutral-dark-hover bg-neutral-normal p-2 shadow-lg">
                <p class="truncate px-2 pb-2 font-body text-xs text-neutral-darker">{{ auth()->user()->email }}</p>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-between rounded-md px-2 py-2 font-heading text-base font-medium text-secondary-normal hover:bg-primary-light-hover">
                        Logout
                        <x-icon name="log-out" class="size-4" />
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
