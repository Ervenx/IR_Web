{{--
    Kartu pengurus (Figma 77-341, mis. grup "Bendahara"): dua bingkai foto bertumpuk yang sedikit miring,
    sosok orang, "Our ...", label periode, panel kaca berbentuk map (tab), badge jabatan, dan bilah nama.
    Semua posisi dalam % kartu dan ukuran teks dalam cqw supaya proporsinya sama di setiap lebar.
    Hover/fokus: bingkai foto naik keluar dari "map" (bingkai depan lebih tinggi dari bingkai belakang).
    $variant "kepala" = kartu besar persegi Kepala Lab (nama rata kanan seperti desain).

    Catatan: jangan beri overflow-hidden pada kartu. Selain memotong efek pop-up, kombinasi
    overflow-hidden + sudut membulat membuat Chromium mengabaikan clip-path pada backdrop blur,
    sehingga seluruh kotak ikut buram, bukan hanya bentuk map.
--}}
@props(['person', 'periode', 'variant' => 'pengurus'])

@php
    $kepala = $variant === 'kepala';
    [$periodeAtas, $periodeBawah] = array_pad(explode('/', $periode, 2), 2, '');
    $lift = 'motion-safe:transition-transform motion-safe:duration-300 motion-safe:ease-out';
@endphp

<div class="@container">
    <article tabindex="0" aria-label="{{ $person['position'] }}: {{ $person['name'] }}"
             class="group relative isolate rounded-t-[6.7cqw] rounded-b-[1.7cqw] bg-neutral-normal-hover outline-none hover:z-10 focus-visible:z-10 focus-visible:ring-3 focus-visible:ring-primary-normal focus-visible:ring-offset-2 {{ $kepala ? 'aspect-square' : 'aspect-[386/380]' }}">
        {{-- Bingkai belakang (miring ke kiri): naik sedikit saat hover. --}}
        <div class="absolute inset-0 {{ $lift }} group-hover:-translate-y-[12%] group-focus-visible:-translate-y-[12%]" aria-hidden="true">
            <div class="absolute top-[10.79%] left-[8.11%] h-[81.86%] w-[80.59%] -rotate-[1.35deg] rounded-[3.34cqw] border border-neutral-dark-active bg-[#D9D9D9] p-[2.49%]">
                <div class="size-full rounded-[2.38cqw] border border-neutral-dark-hover bg-cover bg-left" style="background-image: url('{{ asset('images/struktur/bingkai-bg.webp') }}')"></div>
            </div>
        </div>

        {{-- Bingkai depan + sosok + teks: naik lebih tinggi, keluar dari map. --}}
        <div class="absolute inset-0 {{ $lift }} group-hover:-translate-y-[24%] group-focus-visible:-translate-y-[24%]">
            <div class="absolute top-[8.87%] left-[10.45%] h-[81.86%] w-[80.59%] rotate-[1.52deg] rounded-[3.34cqw] border border-neutral-dark-active bg-[#D9D9D9] p-[2.49%] {{ $lift }} group-hover:shadow-[0_12px_28px_rgba(6,20,29,0.28)] group-focus-visible:shadow-[0_12px_28px_rgba(6,20,29,0.28)]">
                {{-- Foto disusun dalam koordinat bingkai (Figma), jadi mengisi bingkai sampai dasar dan ikut miring. --}}
                <div class="relative size-full overflow-hidden rounded-[2.38cqw] border border-neutral-dark-hover bg-cover bg-left" style="background-image: url('{{ asset('images/struktur/bingkai-bg.webp') }}')">
                    <img src="{{ asset($person['photo']) }}" alt="{{ $person['name'] }}, {{ $person['position'] }}"
                         width="{{ $kepala ? 918 : 591 }}" height="{{ $kepala ? 918 : 591 }}" loading="lazy"
                         class="absolute inset-0 size-full object-cover">
                </div>
            </div>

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
        </div>

        {{-- Panel kaca berbentuk map (Vector 1/2 di Figma); blur hanya di dalam bentuk map. --}}
        <div class="absolute top-[55.8%] left-[0.2%] h-[44%] w-[99.7%]" aria-hidden="true">
            <div class="size-full bg-neutral-normal/45 backdrop-blur-[10px] [clip-path:polygon(0_0,49.2%_0,59.9%_21.2%,100%_21.2%,100%_100%,0_100%)]"></div>
            <img src="{{ asset('images/struktur/panel-tab.svg') }}" alt="" width="385" height="167" loading="lazy" class="absolute inset-0 size-full">
        </div>

        {{-- Teks putih sesuai Figma (permintaan user), walau kontras putih di atas accent-normal hanya 2,3:1 (di bawah WCAG AA). --}}
        <p class="absolute top-[67.3%] left-[4.2%] flex h-[8.47%] items-center justify-center bg-accent-normal px-[3%] font-heading leading-[1.2] font-bold text-neutral-normal {{ $kepala ? 'w-[35.1%] text-[4.07cqw]' : 'w-[34.5%] text-[4.01cqw]' }}">
            {{ $person['position'] }}
        </p>

        <h3 class="absolute top-[77.9%] left-[4.2%] flex h-[16.9%] items-center bg-secondary-normal px-[3%] font-heading leading-[1.2] font-bold text-neutral-normal {{ $kepala ? 'w-[91.7%] justify-end pr-[4.7%] text-right text-[5.59cqw]' : 'w-[92%] justify-center text-center text-[5.51cqw]' }}">
            {{ $person['name'] }}
        </h3>
    </article>
</div>
