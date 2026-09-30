{{-- Section Lokasi & Contact Us (Figma: node 77-196). Dipakai di semua halaman publik lewat layout. --}}
@php
    $field = 'w-full border bg-neutral-normal px-3 font-body text-caption text-secondary-normal placeholder:text-neutral-dark-active focus:outline-2 focus:-outline-offset-1 focus:outline-primary-normal';
    $border = fn (string $name) => $errors->has($name) ? 'border-red-700' : 'border-accent-normal';
@endphp

<section id="kontak" aria-labelledby="kontak-judul" class="scroll-mt-4 bg-neutral-normal pt-12 pb-16 xl:pt-20 xl:pb-40">
    <div class="mx-auto w-full max-w-[1200px] px-4 sm:px-6 xl:px-0">
        <x-section-badge>Kontak Kami</x-section-badge>
        <h2 id="kontak-judul" class="mt-4 font-heading text-[32px] font-medium leading-[1.2] text-primary-normal md:text-[40px] xl:mt-5 xl:text-judul">Lokasi &amp; Contact Us</h2>
        <p class="mt-4 max-w-[488px] font-heading text-base leading-[1.2] text-secondary-normal xl:mt-5 xl:text-nav">
            Kunjungi laboratorium kami atau kirimkan pertanyaan/kerja sama melalui formulir di bawah.
        </p>

        <div class="mt-8 grid gap-5 lg:grid-cols-2 xl:mt-10">
            {{-- Peta --}}
            <div class="relative h-[320px] overflow-hidden bg-secondary-light sm:h-[420px] lg:h-auto lg:min-h-[580px]">
                <iframe src="{{ config('lab.contact.maps_embed_url') }}"
                        title="Peta lokasi {{ config('lab.name') }}"
                        class="absolute inset-0 size-full border-0"
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>

                <div class="absolute inset-x-3 bottom-3 bg-neutral-normal p-3 xl:right-6 xl:bottom-6 xl:left-[15px]">
                    <p class="font-heading text-base font-medium leading-[1.2] text-secondary-normal xl:text-nav">{{ config('lab.name') }}</p>
                    <p class="mt-2 font-body text-xs leading-[1.2] text-primary-normal-hover xl:mt-3 xl:text-caption">
                        @foreach (config('lab.contact.address') as $line)
                            {{ $line }}@unless ($loop->last)<br>@endunless
                        @endforeach
                    </p>
                </div>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('kontak.store') }}" novalidate class="border border-accent-normal px-4 py-6 sm:px-9 sm:pt-[39px] sm:pb-10">
                @csrf

                @if (session('contact_status'))
                    <div role="status" class="mb-6 border border-primary-normal bg-primary-light px-3 py-3 font-body text-caption text-secondary-normal">
                        {{ session('contact_status') }}
                    </div>
                @endif

                @error('contact')
                    <div role="alert" class="mb-6 border border-red-700 bg-red-50 px-3 py-3 font-body text-caption text-red-700">{{ $message }}</div>
                @enderror

                <div class="space-y-6">
                    <div>
                        <label for="kontak-nama" class="block font-heading text-lg font-medium leading-[1.2] xl:text-nav">Nama Lengkap</label>
                        <input id="kontak-nama" name="name" type="text" value="{{ old('name') }}" placeholder="Nama Kamu..." autocomplete="name" required maxlength="100"
                               @error('name') aria-invalid="true" aria-describedby="kontak-nama-error" @enderror
                               class="mt-4 h-[45px] xl:mt-6 {{ $field }} {{ $border('name') }}">
                        @error('name')
                            <p id="kontak-nama-error" class="mt-2 font-body text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kontak-email" class="block font-heading text-lg font-medium leading-[1.2] xl:text-nav">Email</label>
                        <input id="kontak-email" name="email" type="email" value="{{ old('email') }}" placeholder="Nama@email.com" autocomplete="email" required maxlength="255"
                               @error('email') aria-invalid="true" aria-describedby="kontak-email-error" @enderror
                               class="mt-4 h-[45px] xl:mt-6 {{ $field }} {{ $border('email') }}">
                        @error('email')
                            <p id="kontak-email-error" class="mt-2 font-body text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kontak-pesan" class="block font-heading text-lg font-medium leading-[1.2] xl:text-nav">Pesan</label>
                        <textarea id="kontak-pesan" name="message" rows="5" placeholder="Tulis Pertanyaan atau tujuan kerjasama..." required maxlength="2000"
                                  @error('message') aria-invalid="true" aria-describedby="kontak-pesan-error" @enderror
                                  class="mt-4 block h-[130px] resize-y py-3 xl:mt-6 xl:p-5 {{ $field }} {{ $border('message') }}">{{ old('message') }}</textarea>
                        @error('message')
                            <p id="kontak-pesan-error" class="mt-2 font-body text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="flex h-14 w-full items-center justify-center bg-primary-normal-hover p-[18px] font-heading text-xl font-medium text-neutral-normal transition-colors hover:bg-primary-normal-active focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-dark active:bg-primary-normal-active xl:h-[66px] xl:text-button">
                        Kirim Pesan
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
