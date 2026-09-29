{{--
    Kartu pengurus (Figma 77-341, mis. grup "Bendahara"): dua bingkai foto bertumpuk yang sedikit miring,
    sosok orang, "Our ...", label periode, panel kaca berbentuk tab, badge jabatan, dan bilah nama.
    Semua posisi dalam % kartu dan ukuran teks dalam cqw supaya proporsinya sama di setiap lebar.
    $variant "kepala" = kartu besar persegi Kepala Lab (nama rata kanan seperti desain).
--}}
@props(['person', 'periode', 'variant' => 'pengurus'])

@php
    $kepala = $variant === 'kepala';
    [$periodeAtas, $periodeBawah] = array_pad(explode('/', $periode, 2), 2, '');
@endphp

<div class="@container">
    <article class="relative isolate overflow-hidden rounded-t-[6.7cqw] rounded-b-[1.7cqw] bg-neutral-normal-hover {{ $kepala ? 'aspect-square' : 'aspect-[386/380]' }}"
             aria-label="{{ $person['position'] }}: {{ $person['name'] }}">
        {{-- Bingkai belakang (miring ke kiri) dan depan (miring ke kanan). --}}
        @foreach ([['left' => '8.11%', 'rotate' => '-1.35deg'], ['left' => '10.45%', 'rotate' => '1.52deg']] as $frame)
            <div class="absolute top-[8.87%] h-[81.86%] w-[80.59%] rounded-[3.34cqw] border border-neutral-dark-active bg-[#D9D9D9] p-[2.49%]"
                 style="left: {{ $frame['left'] }}; transform: rotate({{ $frame['rotate'] }})" aria-hidden="true">
                <div class="size-full rounded-[2.38cqw] border border-neutral-dark-hover bg-cover bg-left" style="background-image: url('{{ asset('images/struktur/bingkai-bg.webp') }}')"></div>
            </div>
        @endforeach

        <img src="{{ asset($person['photo']) }}" alt="{{ $person['name'] }}, {{ $person['position'] }}"
             width="{{ $kepala ? 918 : 591 }}" height="{{ $kepala ? 918 : 591 }}" loading="lazy"
             class="absolute top-[10.91%] left-[12.46%] h-[77.78%] w-[76.58%] object-contain">

        <p class="absolute top-[16.2%] right-[12.85%] text-right font-heading leading-[1.2] font-bold text-secondary-normal" aria-hidden="true">
            <span class="block text-[6.55cqw]">Our</span>
            <span class="block {{ ($person['tagline_large'] ?? false) ? 'text-[6.55cqw]' : 'text-[5.18cqw]' }}">{{ $person['tagline'] }}</span>
        </p>

        {{-- Di desain label periode tertutup panel kaca; dipindah ke kiri atas foto supaya terbaca. --}}
        <p class="absolute top-[16.2%] left-[15.3%] font-heading text-[6.55cqw] leading-[1.2] font-bold text-secondary-normal">
            <span class="sr-only">Periode {{ $periode }}</span>
            <span class="block" aria-hidden="true">{{ $periodeAtas }}</span>
            <span class="block" aria-hidden="true">{{ $periodeBawah }}</span>
        </p>

        {{-- Panel kaca berbentuk tab dengan garis tepi (Vector 1/2 di Figma). --}}
        <div class="absolute top-[55.8%] left-[0.2%] h-[44%] w-[99.7%]" aria-hidden="true">
            <div class="size-full bg-neutral-normal/45 backdrop-blur-[10px] [clip-path:polygon(0_0,49.2%_0,59.9%_21.2%,100%_21.2%,100%_100%,0_100%)]"></div>
            <img src="{{ asset('images/struktur/panel-tab.svg') }}" alt="" class="absolute inset-0 size-full">
        </div>

        <p class="absolute top-[67.3%] left-[4.2%] flex h-[8.47%] items-center justify-center bg-accent-normal px-[3%] font-heading leading-[1.2] font-bold text-neutral-normal {{ $kepala ? 'w-[35.1%] text-[4.07cqw]' : 'w-[34.5%] text-[4.01cqw]' }}">
            {{ $person['position'] }}
        </p>

        <h3 class="absolute top-[77.9%] left-[4.2%] flex h-[16.9%] items-center bg-secondary-normal px-[3%] font-heading leading-[1.2] font-bold text-neutral-normal {{ $kepala ? 'w-[91.7%] justify-end pr-[4.7%] text-right text-[5.59cqw]' : 'w-[92%] justify-center text-center text-[5.51cqw]' }}">
            {{ $person['name'] }}
        </h3>
    </article>
</div>
