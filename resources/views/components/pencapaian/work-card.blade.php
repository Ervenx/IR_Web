{{-- Kartu work di /pencapaian (Figma 122-370). Seluruh kartu adalah link ke detail. --}}
@props(['work'])

<a href="{{ route('pencapaian.show', $work) }}"
   class="group flex h-full flex-col border-2 border-neutral-dark bg-neutral-normal transition-colors hover:border-primary-normal focus-visible:border-primary-normal focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary-normal">
    <div class="relative aspect-[387/350] overflow-hidden border-b-2 border-neutral-dark transition-colors group-hover:border-primary-normal group-focus-visible:border-primary-normal">
        <img src="{{ $work->photo_url }}" alt="{{ $work->title }}" width="774" height="700" loading="lazy" class="size-full object-cover">
        <p class="absolute bottom-6 left-6 font-heading text-xl leading-[1.2] font-medium xl:text-button">
            <span class="sr-only">Tahun {{ $work->year }}</span>
            @foreach ($work->year_lines as $line)
                <span class="block" aria-hidden="true">{{ $line }}</span>
            @endforeach
        </p>
    </div>
    <div class="flex flex-1 flex-col px-6 pt-6 pb-6">
        <h3 class="line-clamp-2 font-heading text-xl leading-[1.2] font-medium group-hover:text-primary-normal xl:text-button">{{ $work->title }}</h3>
        <p class="mt-4 line-clamp-2 font-heading text-base leading-[1.2] xl:mt-6 xl:text-nav">{{ $work->description }}</p>
    </div>
</a>
