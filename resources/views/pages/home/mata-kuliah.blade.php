@php($mk = config('home.mata_kuliah'))

<section id="mata-kuliah" aria-labelledby="mata-kuliah-judul" class="scroll-mt-4 pt-20 xl:pt-40">
    <div class="mx-auto w-full max-w-[1200px] px-4 sm:px-6 xl:px-0">
        <x-section-badge>{{ $mk['badge'] }}</x-section-badge>
        <h2 id="mata-kuliah-judul" class="mt-4 font-heading text-[32px] leading-[1.2] font-medium text-primary-normal md:text-[40px] xl:mt-5 xl:text-judul">{{ $mk['title'] }}</h2>
        <p class="mt-4 max-w-[488px] font-heading text-base leading-[1.2] xl:mt-5 xl:text-nav">{{ $mk['description'] }}</p>

        <ul class="mt-10 grid gap-5 sm:grid-cols-2 xl:mt-[60px] xl:grid-cols-4 xl:gap-x-5 xl:gap-y-[42px]">
            @foreach ($mk['items'] as $course)
                <li class="border border-accent-normal bg-neutral-normal p-[25px] transition-colors hover:border-secondary-normal xl:min-h-[299px]">
                    <span class="flex size-[50px] items-center justify-center {{ $course['color'] }}" aria-hidden="true">
                        <img src="{{ asset("images/home/courses/{$course['icon']}.svg") }}" alt="" width="30" height="30" loading="lazy" class="size-[30px]">
                    </span>
                    <h3 class="mt-6 font-heading text-nav leading-[1.2] font-medium xl:mt-[38px] xl:min-h-[48px] xl:max-w-[223px]">{{ $course['name'] }}</h3>
                    <p class="mt-4 font-body text-caption leading-[1.2] xl:mt-[38px]">{{ $course['description'] }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
