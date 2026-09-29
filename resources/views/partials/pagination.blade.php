{{-- Navigasi halaman bergaya design system. Hanya tampil kalau lebih dari satu halaman. --}}
@if ($paginator->hasPages())
    @php
        $box = 'flex size-11 items-center justify-center font-heading text-lg font-medium leading-none xl:size-12 xl:text-nav';
        $link = $box.' border border-accent-normal bg-neutral-normal text-secondary-normal transition-colors hover:bg-accent-light-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-normal';
        $disabled = $box.' border border-neutral-dark bg-neutral-normal text-neutral-dark';
    @endphp

    <nav role="navigation" aria-label="Navigasi halaman" class="mt-12 flex justify-center xl:mt-[50px]">
        <ul class="flex flex-wrap items-center justify-center gap-2">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="{{ $disabled }}" aria-disabled="true"><span class="sr-only">Sebelumnya</span><x-icon name="arrow-left" class="size-5" /></span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $link }}"><span class="sr-only">Sebelumnya</span><x-icon name="arrow-left" class="size-5" /></a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="{{ $box }} text-neutral-dark-active">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="{{ $box }} bg-[linear-gradient(-55.32deg,var(--color-accent-normal)_0%,var(--color-primary-normal)_100%)] text-neutral-normal">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="{{ $link }}"><span class="sr-only">Halaman </span>{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $link }}"><span class="sr-only">Berikutnya</span><x-icon name="arrow-left" class="size-5 rotate-180" /></a>
                @else
                    <span class="{{ $disabled }}" aria-disabled="true"><span class="sr-only">Berikutnya</span><x-icon name="arrow-left" class="size-5 rotate-180" /></span>
                @endif
            </li>
        </ul>
    </nav>
@endif
