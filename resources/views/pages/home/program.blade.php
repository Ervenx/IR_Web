{{--
    Program Kami (Figma 77-98 s.d. 82-714). Desktop: daftar tab + panel foto + panel deskripsi.
    Mobile: accordion (detail muncul di bawah item terpilih). Praktikum aktif secara default.
--}}
@php
    $program = config('home.program');
    $items = $program['items'];
    $number = fn (int $i) => str_pad($i + 1, 2, '0', STR_PAD_LEFT);
@endphp

<section id="program" aria-labelledby="program-judul" class="scroll-mt-4 pt-16 xl:pt-20"
         x-data="{
             active: 0,
             photo: 0,
             count: {{ count($items) }},
             select(i) { this.active = i; this.photo = 0 },
             move(step) { this.select((this.active + step + this.count) % this.count); this.$nextTick(() => this.$refs['tab' + this.active]?.focus()) },
         }">
    <div class="mx-auto w-full max-w-[1200px] px-4 sm:px-6 xl:px-0">
        <div class="flex flex-col items-center text-center">
            <x-section-badge>{{ $program['badge'] }}</x-section-badge>
            <h2 id="program-judul" class="mt-4 font-heading text-[32px] leading-[1.2] font-medium text-primary-normal md:text-[40px] xl:mt-5 xl:text-judul">{{ $program['title'] }}</h2>
            <p class="mt-4 max-w-[412px] font-heading text-base leading-[1.2] xl:mt-5 xl:text-nav">{{ $program['description'] }}</p>
        </div>

        {{-- Desktop / tablet lebar --}}
        <div class="mt-10 hidden lg:mt-[60px] lg:grid lg:grid-cols-[285fr_528fr_387fr]">
            <div role="tablist" aria-label="Program laboratorium" aria-orientation="vertical" class="flex flex-col"
                 @keydown.arrow-down.prevent="move(1)" @keydown.arrow-up.prevent="move(-1)">
                @foreach ($items as $i => $item)
                    <button type="button" role="tab" id="program-tab-{{ $i }}" x-ref="tab{{ $i }}"
                            aria-controls="program-panel-{{ $i }}" :aria-selected="(active === {{ $i }}).toString()" aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                            :tabindex="active === {{ $i }} ? 0 : -1" tabindex="{{ $i === 0 ? 0 : -1 }}"
                            @click="select({{ $i }})"
                            :class="active === {{ $i }} ? 'bg-linear-to-r from-primary-normal to-[#1D5069] text-neutral-normal border-transparent' : 'border-primary-light-active text-secondary-normal hover:bg-accent-light'"
                            class="group flex h-[70px] items-center justify-between border px-5 text-left font-heading text-nav leading-[1.2] font-medium transition-colors focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-accent-normal {{ $i === 0 ? 'bg-linear-to-r from-primary-normal to-[#1D5069] text-neutral-normal border-transparent' : 'border-primary-light-active' }}">
                        <span>
                            <span :class="active === {{ $i }} ? 'text-neutral-normal' : 'text-neutral-dark-active'">{{ $number($i) }}</span>&nbsp;{{ $item['name'] }}
                        </span>
                        {{-- Di desain panah hanya terlihat pada program aktif. --}}
                        <x-icon name="arrow-right" class="size-[30px] transition-opacity" ::class="active === {{ $i }} ? 'opacity-100' : 'opacity-0 group-hover:opacity-60'" />
                    </button>
                @endforeach
            </div>

            @foreach ($items as $i => $item)
                <div id="program-panel-{{ $i }}" role="tabpanel" aria-labelledby="program-tab-{{ $i }}" tabindex="0"
                     x-show="active === {{ $i }}" @if ($i > 0) x-cloak @endif
                     class="col-span-2 grid grid-cols-[528fr_387fr] focus-visible:outline-2 focus-visible:outline-primary-normal">
                    @include('pages.home.partials.program-photo', ['item' => $item, 'i' => $i])
                    <div class="border border-primary-light-active p-10">
                        <h3 class="font-heading text-button leading-[1.2] font-medium whitespace-pre text-accent-normal">{{ $number($i) }}  {{ $item['name'] }}</h3>
                        <p class="mt-10 font-heading text-nav leading-[1.2] text-justify">{{ $item['description'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Mobile: accordion --}}
        <div class="mt-10 border-t border-primary-light-active lg:hidden">
            @foreach ($items as $i => $item)
                <div class="border-x border-b border-primary-light-active">
                    <h3>
                        <button type="button" id="program-acc-{{ $i }}" aria-controls="program-acc-panel-{{ $i }}"
                                :aria-expanded="(active === {{ $i }}).toString()" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}"
                                @click="select({{ $i }})"
                                :class="active === {{ $i }} ? 'bg-linear-to-r from-primary-normal to-[#1D5069] text-neutral-normal' : 'text-secondary-normal'"
                                class="flex h-[60px] w-full items-center justify-between px-4 text-left font-heading text-lg font-medium focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-accent-normal {{ $i === 0 ? 'bg-linear-to-r from-primary-normal to-[#1D5069] text-neutral-normal' : '' }}">
                            <span><span :class="active === {{ $i }} ? 'text-neutral-normal' : 'text-neutral-dark-active'">{{ $number($i) }}</span>&nbsp;{{ $item['name'] }}</span>
                            <x-icon name="arrow-right" class="size-6 transition-transform" ::class="active === {{ $i }} && 'rotate-90'" />
                        </button>
                    </h3>
                    <div id="program-acc-panel-{{ $i }}" role="region" aria-labelledby="program-acc-{{ $i }}"
                         x-show="active === {{ $i }}" @if ($i > 0) x-cloak @endif class="space-y-4 p-4">
                        @include('pages.home.partials.program-photo', ['item' => $item, 'i' => $i])
                        <p class="font-heading text-base leading-[1.2]">{{ $item['description'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
