// Web Worker yang menjalankan kode Python dengan Pyodide (tidak memblokir halaman).
// Pyodide dimuat dari jsDelivr (versi di-pin) saat pertama kali dibutuhkan, lalu beautifulsoup4 dimuat.

const PYODIDE_VERSION = '314.0.7';
const INDEX_URL = `https://cdn.jsdelivr.net/pyodide/v${PYODIDE_VERSION}/full/`;

let ready = null;

function load() {
    ready ??= (async () => {
        const { loadPyodide } = await import(/* @vite-ignore */ `${INDEX_URL}pyodide.mjs`);
        const pyodide = await loadPyodide({ indexURL: INDEX_URL });
        await pyodide.loadPackage('beautifulsoup4');
        return pyodide;
    })().catch((error) => {
        ready = null; // izinkan percobaan ulang di Run berikutnya
        throw error;
    });

    return ready;
}

// Traceback ringkas: buang frame internal Pyodide, ganti "<exec>" dengan nama file contoh.
function shortTraceback(message, filename) {
    const lines = [];
    let skip = false;

    for (const line of message.split('\n')) {
        if (line.startsWith('  File "')) {
            skip = ! line.includes('"<exec>"');
            if (skip) continue;
            lines.push(line.replace('"<exec>"', `"${filename}"`));
            continue;
        }
        if (skip && line.startsWith('    ')) continue;
        skip = false;
        lines.push(line);
    }

    return lines.join('\n').trim();
}

self.onmessage = async ({ data }) => {
    if (data.type === 'warmup') {
        load().catch(() => {});
        return;
    }

    const { id, code, filename } = data;
    const post = (message) => self.postMessage({ id, ...message });

    let pyodide;
    try {
        if (! ready) post({ type: 'status', status: 'loading' });
        pyodide = await load();
    } catch (error) {
        post({ type: 'error', text: `Gagal memuat Python: ${error.message}. Periksa koneksi internet lalu coba lagi.` });
        post({ type: 'done' });
        return;
    }

    pyodide.setStdout({ batched: (text) => post({ type: 'stdout', text }) });
    pyodide.setStderr({ batched: (text) => post({ type: 'stderr', text }) });

    post({ type: 'started' });
    try {
        // Namespace baru setiap Run supaya variabel dari Run sebelumnya tidak terbawa.
        await pyodide.runPythonAsync(code, { globals: pyodide.globals.get('dict')() });
    } catch (error) {
        post({ type: 'error', text: shortTraceback(error.message, filename) });
    }
    post({ type: 'done' });
};
