{{-- Badge kecil di atas judul section (Figma: "Kontak Kami", "Arah Lab", dll.). --}}
<span {{ $attributes->class('inline-flex h-10 items-center rounded-[5px] bg-secondary-normal px-3 font-heading text-base font-medium leading-[1.2] text-neutral-normal xl:h-[50px] xl:px-4 xl:text-nav') }}>{{ $slot }}</span>
