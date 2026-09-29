{{--
    Panel foto program: "jendela" bergaris primary dengan tiga titik di bilah atas (Figma 77-109 s.d. 82-714).
    Kalau program punya lebih dari satu foto, titik-titik itu menjadi indikator/tombol foto.
--}}
@php($photos = $item['photos'])

<div class="bg-accent-light p-3 sm:p-5">
    <div class="border border-primary-normal bg-neutral-normal">
        <div class="flex h-[42px] items-center gap-[9px] border-b border-primary-normal px-[13px]">
            @if (count($photos) > 1)
                @foreach ($photos as $p => $photo)
                    <button type="button" @click="photo = {{ $p }}" :aria-current="photo === {{ $p }} ? 'true' : null"
                            :class="photo === {{ $p }} ? 'bg-primary-normal' : 'bg-primary-light-hover hover:bg-primary-light-active'"
                            class="size-4 rounded-full focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-normal">
                        <span class="sr-only">Foto {{ $p + 1 }} {{ $item['name'] }}</span>
                    </button>
                @endforeach
            @else
                @for ($d = 0; $d < 3; $d++)
                    <span class="size-4 rounded-full bg-primary-light-hover" aria-hidden="true"></span>
                @endfor
            @endif
        </div>
        <div class="relative aspect-[486/267] overflow-hidden">
            @foreach ($photos as $p => $photo)
                <img src="{{ asset($photo) }}" alt="Kegiatan {{ $item['name'] }} di Laboratorium Information Retrieval" width="972" height="534" loading="lazy"
                     x-show="photo === {{ $p }}" @if ($p > 0) x-cloak @endif class="absolute inset-0 size-full object-cover">
            @endforeach
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-[54%] bg-linear-to-b from-transparent to-primary-normal" aria-hidden="true"></div>
        </div>
    </div>
</div>
