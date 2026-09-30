// Pewarna sintaks Python yang sangat ringan untuk editor di halaman Belajar.
// Warna mengikuti desain (Figma 77-336): keyword primary, string tersier, builtin accent, komentar abu.

const KEYWORDS = new Set(
    'False None True and as assert async await break class continue def del elif else except finally for from global if import in is lambda nonlocal not or pass raise return try while with yield'.split(' '),
);
const BUILTINS = new Set(
    'print len range str int float bool list dict set tuple sum min max sorted enumerate zip open input type isinstance round abs any all map filter reversed'.split(' '),
);

// komentar | string (termasuk triple quote & prefiks f/r/b) | angka | nama
const TOKEN = /(#[^\n]*)|((?:[rRbBfF]{1,2})?(?:"""[\s\S]*?(?:"""|$)|'''[\s\S]*?(?:'''|$)|"(?:\\.|[^"\\\n])*"?|'(?:\\.|[^'\\\n])*'?))|(\b\d+(?:\.\d+)?\b)|([A-Za-z_]\w*)/g;

const escape = (text) => text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
const wrap = (cls, text) => `<span class="${cls}">${escape(text)}</span>`;

export function highlightPython(code) {
    let html = '';
    let last = 0;

    for (const match of code.matchAll(TOKEN)) {
        const [token, comment, string, number, word] = match;
        html += escape(code.slice(last, match.index));

        if (comment) html += wrap('tok-comment', token);
        else if (string) html += wrap('tok-string', token);
        else if (number) html += wrap('tok-number', token);
        else if (KEYWORDS.has(word)) html += wrap('tok-keyword', token);
        else if (BUILTINS.has(word)) html += wrap('tok-builtin', token);
        else html += escape(token);

        last = match.index + token.length;
    }

    // Baris kosong terakhir tetap punya tinggi supaya sejajar dengan textarea.
    return html + escape(code.slice(last)) + '\n';
}
