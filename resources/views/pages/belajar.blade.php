{{-- Belajar (Figma 77-236). Konten di config/belajar.php; interaksi di resources/js/belajar/*. --}}
@extends('layouts.app')

@php
    $b = config('belajar');
    $jsTopics = collect($b['topics'])->map(fn ($t, $slug) => [
        'slug' => $slug,
        'filename' => $t['code']['filename'] ?? null,
        'source' => $t['code']['source'] ?? '',
        'quiz' => $t['quiz'] ?? [],
    ])->values();
@endphp

@section('title', $b['meta']['title'])
@section('description', $b['meta']['description'])

@section('content')
    <div x-data="belajarPage(@js($jsTopics))" class="mx-auto w-full max-w-[1200px] px-4 pt-12 sm:px-6 xl:px-0 xl:pt-20">
        <header class="flex flex-col items-center text-center">
            <x-section-badge>{{ $b['badge'] }}</x-section-badge>
            <h1 class="mt-4 font-heading text-[30px] leading-[1.2] font-medium text-primary-normal md:text-[40px] xl:mt-5 xl:text-judul">{{ $b['title'] }}</h1>
            <p class="mt-4 max-w-[643px] font-heading text-base leading-[1.2] xl:mt-5 xl:text-nav">{{ $b['subtitle'] }}</p>
        </header>

        {{-- Anchor untuk /belajar#<slug> (mis. dari footer); tab dipilih lewat hash oleh Alpine. --}}
        <div class="relative">
            @foreach (array_keys($b['topics']) as $slug)
                <span id="{{ $slug }}" class="absolute -top-4" aria-hidden="true"></span>
            @endforeach
        </div>

        <div role="tablist" aria-label="Topik belajar" @keydown="onTabKey($event)"
             class="mt-8 flex flex-wrap justify-center gap-3 xl:mt-[30px] xl:gap-6">
            @foreach ($b['topics'] as $slug => $topic)
                <button type="button" role="tab" id="tab-{{ $slug }}" aria-controls="panel-{{ $slug }}"
                        :aria-selected="(active === @js($slug)).toString()" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                        :tabindex="active === @js($slug) ? 0 : -1" tabindex="{{ $loop->first ? 0 : -1 }}"
                        @click="select(@js($slug))"
                        :class="active === @js($slug) ? 'bg-primary-normal-hover text-neutral-normal border-primary-normal-hover' : 'bg-neutral-normal text-secondary-normal border-accent-normal hover:bg-accent-light-hover'"
                        class="flex h-[52px] items-center justify-center gap-2.5 border px-4 font-heading text-lg leading-[1.2] transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-normal xl:h-[61px] xl:px-[18px] xl:text-button">
                    <x-belajar.topic-icon :name="$topic['icon']" />
                    {{ $topic['label'] }}
                </button>
            @endforeach
        </div>

        {{-- Umpan balik quiz diumumkan untuk pembaca layar. --}}
        <p class="sr-only" aria-live="polite" x-text="announcement"></p>

        @foreach ($b['topics'] as $slug => $topic)
            <section id="panel-{{ $slug }}" role="tabpanel" aria-labelledby="tab-{{ $slug }}" tabindex="-1"
                     x-show="active === @js($slug)" @unless ($loop->first) x-cloak @endunless class="mt-8 xl:mt-10">
                <h2 class="sr-only">{{ $topic['label'] }}</h2>
                {{-- Topik tanpa quiz (mis. Data Ingestion): video saja, di tengah. --}}
                <div @class(['grid gap-5', 'lg:grid-cols-[692fr_488fr]' => $topic['quiz'], 'mx-auto max-w-[820px]' => ! $topic['quiz']])>
                    <x-belajar.video :video="$topic['video']" :slug="$slug" />

                    @if ($topic['quiz'])
                    {{-- Latihan Singkat (Figma 77-266 s.d. 77-286) --}}
                    <div id="quiz-{{ $slug }}" tabindex="-1" class="flex flex-col border border-accent-normal bg-neutral-normal p-5 outline-none xl:p-9">
                        <div class="flex items-center gap-4 xl:gap-6">
                            <span class="flex size-[50px] shrink-0 items-center justify-center bg-tersier-light-active text-tersier-darker xl:size-[60px]" aria-hidden="true">
                                <svg class="size-8" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M16 29.3333C23.3638 29.3333 29.3333 23.3638 29.3333 16C29.3333 8.6362 23.3638 2.66667 16 2.66667C8.6362 2.66667 2.66667 8.6362 2.66667 16C2.66667 23.3638 8.6362 29.3333 16 29.3333Z"/><path d="M16 10.6667V16"/><path d="M16 21.3333H16.0133"/></svg>
                            </span>
                            <h3 class="font-heading text-xl leading-[1.2] font-medium xl:text-button">Latihan Singkat</h3>
                        </div>
                        @if ($topic['quiz_intro'] ?? null)
                            <p class="mt-4 font-body text-sm leading-[1.5] text-neutral-darker xl:mt-5">{{ $topic['quiz_intro'] }}</p>
                        @endif

                        {{-- Soal --}}
                        <template x-if="! quiz[@js($slug)].finished">
                            <div class="flex flex-1 flex-col">
                                <fieldset class="mt-6 xl:mt-[39px]">
                                    <legend class="font-heading text-lg leading-[1.2] font-medium xl:text-nav" x-text="question(@js($slug)).question"></legend>
                                    <div class="mt-5 space-y-3.5 xl:mt-[39px]">
                                        <template x-for="(option, i) in question(@js($slug)).options" :key="quiz[@js($slug)].index + '-' + i">
                                            <button type="button" @click="choose(@js($slug), i)" :disabled="quiz[@js($slug)].selected !== null"
                                                    :aria-pressed="(quiz[@js($slug)].selected === i).toString()"
                                                    :class="{
                                                        'border-primary-normal hover:bg-primary-light-hover': optionState(@js($slug), i) === 'idle',
                                                        'border-primary-normal bg-primary-light-active': optionState(@js($slug), i) === 'correct',
                                                        'border-red-700 bg-red-50': optionState(@js($slug), i) === 'wrong',
                                                        'border-primary-light-active opacity-60': optionState(@js($slug), i) === 'dim',
                                                    }"
                                                    class="flex w-full items-center gap-4 border p-2.5 text-left font-heading text-base leading-[1.2] font-medium focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-normal disabled:cursor-default xl:text-nav">
                                                {{-- Indikator: lingkaran (belum dijawab), centang (benar), silang (salah). --}}
                                                <span class="flex size-[25px] shrink-0 items-center justify-center rounded-full border-4"
                                                      :class="{
                                                          'border-secondary-normal': optionState(@js($slug), i) === 'idle' || optionState(@js($slug), i) === 'dim',
                                                          'border-primary-normal-hover bg-primary-normal-hover text-neutral-normal': optionState(@js($slug), i) === 'correct',
                                                          'border-red-700 bg-red-700 text-neutral-normal': optionState(@js($slug), i) === 'wrong',
                                                      }" aria-hidden="true">
                                                    <svg x-show="optionState(@js($slug), i) === 'correct'" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                                    <svg x-show="optionState(@js($slug), i) === 'wrong'" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                                </span>
                                                <span x-text="option"></span>
                                                <span class="sr-only" x-show="optionState(@js($slug), i) === 'correct'">(jawaban benar)</span>
                                                <span class="sr-only" x-show="optionState(@js($slug), i) === 'wrong'">(jawaban kamu, salah)</span>
                                            </button>
                                        </template>
                                    </div>
                                </fieldset>

                                <div x-show="quiz[@js($slug)].selected !== null" x-cloak class="mt-5">
                                    <p class="font-heading text-base leading-[1.2] font-bold"
                                       :class="quiz[@js($slug)].selected === question(@js($slug)).answer ? 'text-primary-normal-hover' : 'text-red-700'"
                                       x-text="quiz[@js($slug)].selected === question(@js($slug)).answer ? 'Benar!' : 'Kurang tepat.'"></p>
                                    <p class="mt-1 font-body text-sm leading-[1.4]" x-text="question(@js($slug)).explanation"></p>
                                    <button type="button" id="quiz-next-{{ $slug }}" @click="next(@js($slug))"
                                            class="mt-4 inline-flex h-11 items-center gap-2 bg-primary-normal-hover px-4 font-heading text-base font-medium text-neutral-normal hover:bg-primary-normal-active focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-dark">
                                        <span x-text="quiz[@js($slug)].index + 1 < {{ count($topic['quiz']) }} ? 'Lanjut' : 'Lihat Skor'">Lanjut</span>
                                        <x-icon name="arrow-right" class="size-5" />
                                    </button>
                                </div>

                                <div class="mt-auto pt-8">
                                    <div class="flex justify-between font-body text-caption font-medium">
                                        <span x-text="`Soal ${quiz[@js($slug)].index + 1} dari {{ count($topic['quiz']) }}`">Soal 1 dari {{ count($topic['quiz']) }}</span>
                                        <span x-text="`${progress(@js($slug))}%`">0%</span>
                                    </div>
                                    <div class="mt-[25px] h-[11px] bg-primary-light-active" role="progressbar" aria-label="Progres latihan"
                                         aria-valuemin="0" aria-valuemax="100" :aria-valuenow="progress(@js($slug))">
                                        <div class="h-full bg-tersier-normal transition-[width] duration-300" :style="`width: ${progress(@js($slug))}%`"></div>
                                    </div>
                                </div>
                            </div>
                        </template>

                        {{-- Skor akhir --}}
                        <template x-if="quiz[@js($slug)].finished">
                            <div class="flex flex-1 flex-col items-center justify-center py-10 text-center">
                                <p class="font-heading text-lg font-medium">Skor kamu</p>
                                <p class="mt-2 font-heading text-[56px] leading-none font-bold text-primary-normal"
                                   x-text="`${quiz[@js($slug)].score}/{{ count($topic['quiz']) }}`"></p>
                                <p class="mt-4 max-w-[320px] font-heading text-base leading-[1.2]"
                                   x-text="quiz[@js($slug)].score === {{ count($topic['quiz']) }} ? 'Sempurna! Kamu sudah memahami materi ini.' : 'Coba ulangi dan pelajari lagi videonya.'"></p>
                                <button type="button" @click="retry(@js($slug))"
                                        class="mt-6 inline-flex h-11 items-center gap-2 border border-primary-normal px-5 font-heading text-base font-medium text-secondary-normal hover:bg-primary-light-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-normal">
                                    Ulangi
                                </button>
                            </div>
                        </template>
                    </div>
                    @endif
                </div>

                @if ($topic['code'])
                {{-- Judul & petunjuk praktik di atas editor (apa yang harus dilakukan pengunjung). --}}
                <div class="mt-10 xl:mt-14">
                    <x-section-badge>Coba Langsung</x-section-badge>
                    <h3 class="mt-3 font-heading text-xl leading-[1.2] font-bold text-secondary-normal xl:mt-4 xl:text-button">{{ $topic['code']['tagline'] }}</h3>
                    <p class="mt-2 max-w-[900px] font-heading text-base leading-[1.4] xl:mt-3 xl:text-nav">{{ $topic['code']['intro'] }}</p>
                    <p class="mt-2 font-body text-sm leading-[1.5] text-neutral-darker">Kode berjalan langsung di browser. Run menjalankan kode, Reset mengembalikan kode awal, dan ikon salin menyalin kode ke clipboard.</p>
                </div>

                {{-- Contoh kode (Figma 77-287 s.d. 77-340) --}}
                <div class="focus-on-dark mt-5 overflow-hidden bg-secondary-normal-active text-neutral-normal xl:mt-6" data-editor>
                    {{-- Di layar sempit tombol turun ke baris kedua supaya nama file tidak terpotong. --}}
                    <div class="flex min-h-16 flex-wrap items-center gap-x-3 gap-y-3 bg-secondary-normal px-4 py-3 sm:flex-nowrap sm:py-0 xl:h-20 xl:px-[18px]">
                        <span class="flex gap-[9px]" aria-hidden="true">
                            <span class="size-3 rounded-full bg-secondary-light-active xl:size-4"></span>
                            <span class="size-3 rounded-full bg-secondary-light-active xl:size-4"></span>
                            <span class="size-3 rounded-full bg-secondary-light-active xl:size-4"></span>
                        </span>
                        <label for="editor-{{ $slug }}" class="min-w-0 truncate font-heading text-base font-medium text-secondary-light-active xl:ml-4 xl:text-nav">{{ $topic['code']['filename'] }}</label>

                        <div class="ml-auto flex shrink-0 items-center gap-2">
                            <button type="button" @click="copy(@js($slug))"
                                    :aria-label="copied === @js($slug) ? 'Kode tersalin' : 'Salin kode'" aria-label="Salin kode"
                                    :title="copied === @js($slug) ? 'Tersalin' : 'Salin kode'" title="Salin kode"
                                    class="inline-flex size-11 items-center justify-center border border-secondary-light-active text-secondary-light-active hover:bg-secondary-dark focus-visible:outline-2 focus-visible:outline-accent-normal">
                                <x-icon name="copy" class="size-5" x-show="copied !== {{ Js::from($slug) }}" />
                                <x-icon name="check" class="size-5 text-accent-normal" x-show="copied === {{ Js::from($slug) }}" x-cloak />
                            </button>
                            <button type="button" @click="reset(@js($slug))" :disabled="running"
                                    class="inline-flex h-11 items-center gap-1.5 border border-secondary-light-active px-3 font-heading text-base text-secondary-light-active hover:bg-secondary-dark disabled:opacity-50 focus-visible:outline-2 focus-visible:outline-accent-normal">
                                Reset
                            </button>
                            <button type="button" @click="run(@js($slug))" :disabled="running"
                                    class="inline-flex h-11 min-w-[99px] items-center justify-center gap-1.5 bg-primary-normal-hover px-3 font-heading text-xl text-neutral-normal hover:bg-primary-normal-active disabled:cursor-wait disabled:opacity-70 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-normal xl:text-button">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                                <span x-text="running ? (status[@js($slug)] ? 'Jalan...' : 'Tunggu...') : 'Run'">Run</span>
                            </button>
                        </div>
                    </div>

                    {{-- Editor: textarea transparan di atas <pre> berwarna; gutter nomor baris. --}}
                    <div class="relative flex h-[360px] font-body text-sm leading-[1.6] xl:h-[480px] xl:text-base">
                        <div class="w-12 shrink-0 overflow-hidden border-r border-secondary-normal py-4 text-right text-secondary-light-active/60 select-none" aria-hidden="true">
                            <div data-gutter class="pr-3">
                                <template x-for="n in lines(@js($slug))" :key="n"><div x-text="n"></div></template>
                            </div>
                        </div>
                        <div class="relative min-w-0 flex-1 overflow-hidden">
                            <pre data-highlight class="pointer-events-none absolute top-0 left-0 m-0 min-w-full p-4 whitespace-pre" aria-hidden="true" x-html="highlight(@js($slug))"></pre>
                            <textarea id="editor-{{ $slug }}" x-model="code[@js($slug)]" spellcheck="false" autocapitalize="off" autocomplete="off" wrap="off"
                                      @keydown="onEditorKey($event, @js($slug))" @scroll="syncScroll($event)"
                                      aria-describedby="editor-hint-{{ $slug }}"
                                      class="absolute inset-0 size-full resize-none overflow-auto bg-transparent p-4 whitespace-pre text-transparent caret-neutral-normal outline-none selection:bg-primary-normal/40 focus-visible:ring-2 focus-visible:ring-accent-normal focus-visible:ring-inset">{{ $topic['code']['source'] }}</textarea>
                        </div>
                    </div>
                    <p id="editor-hint-{{ $slug }}" class="sr-only">Editor kode Python. Tab menyisipkan 4 spasi; tekan Esc lalu Tab untuk keluar dari editor.</p>

                    <div class="bg-secondary-normal px-4 py-4 xl:px-[18px] xl:py-[18px]">
                        <p class="font-heading text-xl font-medium text-secondary-light-active xl:text-button">Output</p>
                        <div class="mt-2 max-h-60 min-h-12 overflow-auto font-body text-sm leading-[1.5] xl:text-base" role="log" aria-live="polite" aria-label="Output {{ $topic['code']['filename'] }}">
                            <p x-show="status[@js($slug)]" x-text="status[@js($slug)]" class="text-accent-light-active italic"></p>
                            <template x-for="(line, i) in output[@js($slug)]" :key="i">
                                <pre class="m-0 whitespace-pre"
                                     :class="{
                                         'text-neutral-normal': line.type === 'stdout',
                                         'text-tersier-light-active': line.type === 'stderr',
                                         'mt-2 border-l-4 border-red-400 bg-red-950/40 py-1 pl-3 text-red-200': line.type === 'error',
                                         'text-secondary-light-active italic': line.type === 'note',
                                     }" x-text="line.text"></pre>
                            </template>
                            <p x-show="! status[@js($slug)] && output[@js($slug)].length === 0" class="text-secondary-light-active/70">Tekan Run untuk menjalankan kode.</p>
                        </div>
                    </div>
                </div>
                @endif

                <x-belajar.dashboard :dashboard="$b['dashboard']" />
            </section>
        @endforeach
    </div>
@endsection
