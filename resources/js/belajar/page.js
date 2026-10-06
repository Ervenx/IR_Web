// Komponen Alpine halaman Belajar: tab topik (sinkron dengan hash URL), quiz, dan editor + runner Python.
// Setiap topik menyimpan status quiz, kode, dan output-nya sendiri, jadi pindah tab tidak menghapus apa pun.

import { highlightPython } from './highlight';
import { runPython, TIMEOUT_MS } from './python-runner';

/**
 * @param {Array<{slug: string, filename: string, source: string, quiz: Array<{options: string[], answer: number, explanation: string}>}>} topics
 */
export function belajarPage(topics) {
    const slugs = topics.map((topic) => topic.slug);
    const bySlug = Object.fromEntries(topics.map((topic) => [topic.slug, topic]));
    const each = (make) => Object.fromEntries(slugs.map((slug) => [slug, make(slug)]));

    return {
        slugs,
        active: slugs[0],
        quiz: each(() => ({ index: 0, selected: null, score: 0, finished: false })),
        announcement: '',
        code: each((slug) => bySlug[slug].source),
        output: each(() => []),
        status: each(() => ''),
        running: false,
        releaseTab: false,
        copied: null,
        copiedTimer: null,

        init() {
            this.syncFromHash();
            window.addEventListener('hashchange', () => this.syncFromHash());
        },

        // ---- Tab -------------------------------------------------------------

        syncFromHash() {
            const slug = decodeURIComponent(window.location.hash.slice(1));
            this.active = slugs.includes(slug) ? slug : slugs[0];
        },

        select(slug, focus = false) {
            this.active = slug;
            history.replaceState(null, '', `#${slug}`);
            if (focus) this.$nextTick(() => document.getElementById(`tab-${slug}`)?.focus());
        },

        onTabKey(event) {
            const index = slugs.indexOf(this.active);
            const target = {
                ArrowRight: slugs[(index + 1) % slugs.length],
                ArrowLeft: slugs[(index - 1 + slugs.length) % slugs.length],
                Home: slugs[0],
                End: slugs[slugs.length - 1],
            }[event.key];

            if (target) {
                event.preventDefault();
                this.select(target, true);
            }
        },

        // ---- Quiz ------------------------------------------------------------

        question(slug) {
            return bySlug[slug].quiz[this.quiz[slug].index];
        },

        progress(slug) {
            const state = this.quiz[slug];
            const done = state.index + (state.selected !== null ? 1 : 0);
            return Math.round((done / bySlug[slug].quiz.length) * 100);
        },

        choose(slug, option) {
            const state = this.quiz[slug];
            if (state.selected !== null) return;

            const question = this.question(slug);
            state.selected = option;

            if (option === question.answer) {
                state.score++;
                this.announcement = `Benar. ${question.explanation}`;
            } else {
                this.announcement = `Kurang tepat. Jawaban yang benar: ${question.options[question.answer]}. ${question.explanation}`;
            }

            // Pilihan dinonaktifkan setelah dijawab, jadi fokus keyboard dipindah ke tombol Lanjut.
            this.$nextTick(() => document.getElementById(`quiz-next-${slug}`)?.focus());
        },

        optionState(slug, option) {
            const state = this.quiz[slug];
            if (state.selected === null) return 'idle';
            if (option === this.question(slug).answer) return 'correct';
            return option === state.selected ? 'wrong' : 'dim';
        },

        next(slug) {
            const state = this.quiz[slug];
            if (state.index + 1 >= bySlug[slug].quiz.length) {
                state.finished = true;
                this.announcement = `Latihan selesai. Skor kamu ${state.score} dari ${bySlug[slug].quiz.length}.`;
            } else {
                state.index++;
                state.selected = null;
                this.announcement = '';
            }
            // Soal baru: fokus ke pilihan pertama; selesai: fokus ke kotak skor.
            this.$nextTick(() => {
                const box = document.getElementById(`quiz-${slug}`);
                (state.finished ? box : box?.querySelector('fieldset button'))?.focus();
            });
        },

        retry(slug) {
            this.quiz[slug] = { index: 0, selected: null, score: 0, finished: false };
            this.announcement = '';
            this.$nextTick(() => document.querySelector(`#quiz-${slug} fieldset button`)?.focus());
        },

        // ---- Editor ----------------------------------------------------------

        highlight(slug) {
            return highlightPython(this.code[slug]);
        },

        lines(slug) {
            return this.code[slug].split('\n').length;
        },

        // Tab menyisipkan 4 spasi. Esc lalu Tab = keluar dari editor (supaya keyboard tidak terjebak).
        onEditorKey(event, slug) {
            if (event.key === 'Escape') {
                this.releaseTab = true;
                return;
            }
            if (event.key !== 'Tab') {
                this.releaseTab = false;
                return;
            }
            if (this.releaseTab || event.shiftKey) {
                this.releaseTab = false;
                return;
            }

            event.preventDefault();
            const area = event.target;
            const { selectionStart: start, selectionEnd: end } = area;
            this.code[slug] = this.code[slug].slice(0, start) + '    ' + this.code[slug].slice(end);
            this.$nextTick(() => area.setSelectionRange(start + 4, start + 4));
        },

        syncScroll(event) {
            const { scrollTop, scrollLeft } = event.target;
            const panel = event.target.closest('[data-editor]');
            panel.querySelector('[data-highlight]').style.transform = `translate(${-scrollLeft}px, ${-scrollTop}px)`;
            panel.querySelector('[data-gutter]').style.transform = `translateY(${-scrollTop}px)`;
        },

        reset(slug) {
            this.code[slug] = bySlug[slug].source;
            this.output[slug] = [];
            this.status[slug] = '';
        },

        // Salin isi editor (termasuk perubahan pengunjung). Clipboard API hanya ada di HTTPS/localhost,
        // jadi ada cadangan lewat textarea + execCommand untuk situs HTTP biasa.
        async copy(slug) {
            const text = this.code[slug];
            let ok = false;
            try {
                await navigator.clipboard.writeText(text);
                ok = true;
            } catch {
                const area = document.getElementById(`editor-${slug}`);
                const { selectionStart, selectionEnd } = area;
                area.select();
                ok = document.execCommand('copy');
                area.setSelectionRange(selectionStart, selectionEnd);
            }

            this.copied = ok ? slug : null;
            this.announcement = ok ? 'Kode disalin ke clipboard.' : 'Gagal menyalin kode. Pilih teks lalu tekan Ctrl+C.';
            clearTimeout(this.copiedTimer);
            this.copiedTimer = setTimeout(() => { this.copied = null; }, 2000);
        },

        // ---- Run -------------------------------------------------------------

        async run(slug) {
            if (this.running) return;

            this.running = true;
            this.output[slug] = [];
            this.status[slug] = '';

            await runPython(this.code[slug], bySlug[slug].filename, (event) => {
                const out = this.output[slug];
                switch (event.type) {
                    case 'status':
                        this.status[slug] = 'Memuat Python...';
                        break;
                    case 'started':
                        this.status[slug] = 'Menjalankan...';
                        break;
                    case 'stdout':
                        out.push({ type: 'stdout', text: event.text });
                        break;
                    case 'stderr':
                        out.push({ type: 'stderr', text: event.text });
                        break;
                    case 'error':
                        out.push({ type: 'error', text: event.text });
                        break;
                    case 'timeout':
                        out.push({ type: 'error', text: `Eksekusi dihentikan: melebihi ${TIMEOUT_MS / 1000} detik` });
                        break;
                }
            });

            if (this.output[slug].length === 0) {
                this.output[slug].push({ type: 'note', text: '(Program selesai tanpa output)' });
            }
            this.status[slug] = '';
            this.running = false;
        },
    };
}
