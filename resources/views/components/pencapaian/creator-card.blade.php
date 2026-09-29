{{-- Kartu creator di /pencapaian?sort=creator (Figma 202-60). Link ke daftar karya creator itu. --}}
@props(['creator'])

<a href="{{ route('pencapaian.index', ['sort' => 'work', 'creator' => $creator->slug]) }}"
   class="group flex h-full flex-col border-2 border-neutral-dark bg-neutral-normal transition-colors hover:border-primary-normal focus-visible:border-primary-normal focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary-normal">
    <div class="relative aspect-square overflow-hidden border-b-2 border-neutral-dark transition-colors group-hover:border-primary-normal group-focus-visible:border-primary-normal">
        <img src="{{ $creator->photo_url }}" alt="{{ $creator->name }}" width="570" height="570" loading="lazy" class="size-full object-cover">
        <span class="absolute top-2 right-2 rounded-[5px] bg-secondary-normal px-2 py-1 font-heading text-xs font-medium text-neutral-normal sm:top-3 sm:right-3 sm:px-2.5 sm:text-caption">
            {{ $creator->works_count }} Karya
        </span>
        <p class="absolute bottom-2 left-3 font-heading text-lg leading-[1.2] font-medium sm:bottom-[14px] sm:left-6 xl:text-button">
            <span class="sr-only">Angkatan {{ $creator->batch_year }}</span>
            @foreach (str_split((string) $creator->batch_year, 2) as $line)
                <span class="block" aria-hidden="true">{{ $line }}</span>
            @endforeach
        </p>
    </div>
    <div class="flex flex-1 flex-col px-3 pt-3 pb-4 sm:px-6 sm:pt-6 sm:pb-6">
        <h3 class="line-clamp-2 font-heading text-base leading-[1.2] font-medium group-hover:text-primary-normal sm:min-h-[60px] sm:text-xl xl:text-button">{{ $creator->name }}</h3>
        <p class="mt-2 font-heading text-sm leading-[1.2] sm:mt-[19px] sm:text-base xl:text-nav">{{ $creator->status_label }}</p>
    </div>
</a>
