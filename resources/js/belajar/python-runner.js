// Satu worker Python dipakai bersama oleh ketiga tab. Batas waktu eksekusi 10 detik:
// kalau lewat, worker dimatikan dan worker baru langsung disiapkan untuk Run berikutnya.

import workerUrl from './python.worker.js?worker&url';

export const TIMEOUT_MS = 10_000;

let worker = null;
let sequence = 0;

function createWorker() {
    const url = new URL(workerUrl, import.meta.url);

    if (url.origin === location.origin) {
        return new Worker(url, { type: 'module' });
    }

    // Worker tidak boleh dibuat langsung dari origin lain (mis. server Vite saat `npm run dev`,
    // atau ASSET_URL di CDN). Bungkus dengan blob yang meng-import script aslinya.
    const shim = URL.createObjectURL(new Blob([`import ${JSON.stringify(url.href)};`], { type: 'text/javascript' }));
    return new Worker(shim, { type: 'module' });
}

function replaceWorker() {
    worker?.terminate();
    worker = createWorker();
    worker.postMessage({ type: 'warmup' });
}

/**
 * Jalankan kode Python. onEvent menerima {type: 'status'|'started'|'stdout'|'stderr'|'error'|'timeout', ...}.
 * Promise selesai saat eksekusi selesai, gagal, atau dihentikan karena batas waktu.
 */
export function runPython(code, filename, onEvent) {
    worker ??= createWorker();
    const current = worker;
    const id = ++sequence;

    return new Promise((resolve) => {
        let timer = null;

        const finish = () => {
            clearTimeout(timer);
            current.removeEventListener('message', onMessage);
            current.removeEventListener('error', onError);
            resolve();
        };

        const onMessage = ({ data }) => {
            if (data.id !== id) return;

            if (data.type === 'done') return finish();

            if (data.type === 'started') {
                // Waktu dihitung sejak kode mulai berjalan, bukan saat Pyodide dimuat.
                timer = setTimeout(() => {
                    replaceWorker();
                    onEvent({ type: 'timeout' });
                    finish();
                }, TIMEOUT_MS);
            }

            onEvent(data);
        };

        const onError = (event) => {
            event.preventDefault();
            current.terminate();
            if (worker === current) worker = null;
            onEvent({ type: 'error', text: `Worker Python berhenti: ${event.message ?? 'kesalahan tidak diketahui'}` });
            finish();
        };

        current.addEventListener('message', onMessage);
        current.addEventListener('error', onError);
        current.postMessage({ id, code, filename });
    });
}
