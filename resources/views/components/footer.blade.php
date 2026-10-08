{{-- Footer publik (Figma: node 81-663). --}}
@php
    $home = route('home');
    $columns = [
        'Navigasi' => [
            'Visi & Misi' => $home.'#visi-misi',
            'Our Program' => $home.'#program',
            'Mata Kuliah' => $home.'#mata-kuliah',
            'Software & Tools' => $home.'#tools',
            'Struktur Kepengurusan' => route('struktur'),
        ],
        'Belajar' => [
            'Web Scraping' => route('belajar').'#web-scraping',
            'Web Crawling' => route('belajar').'#web-crawling',
            'Integrasi API' => route('belajar').'#api',
            'Data Ingestion' => route('belajar').'#data-ingestion',
        ],
        'Kontak' => [
            config('lab.contact.email') => 'mailto:'.config('lab.contact.email'),
        ],
        'Social Media' => [
            'Instagram' => config('lab.social.instagram'),
            'LinkedIn' => config('lab.social.linkedin'),
        ],
    ];
    $heading = 'font-heading text-lg font-bold leading-[1.2] text-neutral-normal xl:text-button';
    $link = 'font-heading text-base font-medium leading-[1.2] text-neutral-normal underline-offset-4 transition-colors hover:underline xl:text-button';
@endphp

{{-- Gradasi Figma #3E94AF -> #1D5069; awal digelapkan ke primary-normal-hover supaya teks putih lolos WCAG AA. --}}
<footer class="focus-on-dark bg-linear-to-b from-primary-normal-hover to-[#1D5069] text-neutral-normal">
    <div class="mx-auto w-full max-w-[1200px] px-4 pt-12 sm:px-6 xl:px-0 xl:pt-20">
        <img src="{{ Vite::asset('resources/images/logo-ir-white.png') }}" alt="Logo Lab IR" width="82" height="79" loading="lazy" class="h-auto w-16 xl:w-[82px]">
        <p class="mt-6 max-w-[387px] font-heading text-lg font-medium leading-[1.2] xl:mt-9 xl:text-button">
            Laboratorium Information Retrieval, Institut Teknologi PLN
        </p>

        <div class="mt-10 grid grid-cols-2 gap-x-6 gap-y-8 sm:grid-cols-3 xl:mt-20 xl:grid-cols-[508fr_420fr_272fr] xl:gap-0">
            <nav aria-label="Navigasi footer">
                <h2 class="{{ $heading }}">Navigasi</h2>
                <ul class="mt-4 space-y-3 xl:mt-6 xl:space-y-6">
                    @foreach ($columns['Navigasi'] as $label => $url)
                        <li><a href="{{ $url }}" class="{{ $link }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <nav aria-label="Belajar">
                <h2 class="{{ $heading }}">Belajar</h2>
                <ul class="mt-4 space-y-3 xl:mt-6 xl:space-y-6">
                    @foreach ($columns['Belajar'] as $label => $url)
                        <li><a href="{{ $url }}" class="{{ $link }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>

            {{-- Kontak dipindah ke bawah Social Media (permintaan user; di Figma berada di bawah Belajar). --}}
            <div class="space-y-8 xl:space-y-12">
                <div>
                    <h2 class="{{ $heading }}">Social Media</h2>
                    <ul class="mt-4 space-y-3 xl:mt-6 xl:space-y-6">
                        @foreach ($columns['Social Media'] as $label => $url)
                            <li><a href="{{ $url }}" class="{{ $link }}" @if ($url !== '#') target="_blank" rel="noopener" @endif>{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h2 class="{{ $heading }}">Kontak</h2>
                    <ul class="mt-4 xl:mt-6">
                        @foreach ($columns['Kontak'] as $label => $url)
                            {{-- <wbr> agar di layar sempit baris patah setelah "@", bukan di tengah kata. --}}
                            <li><a href="{{ $url }}" class="{{ $link }}">{!! str_replace('@', '@<wbr>', e($label)) !!}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="mt-12 h-0.5 bg-neutral-normal-hover xl:mt-20"></div>
        <p class="py-8 text-center font-heading text-sm font-medium leading-[1.2] xl:py-[50px] xl:text-button">
            © 2026 Laboratorium Information Retrieval — Institut Teknologi PLN
        </p>
    </div>
</footer>
