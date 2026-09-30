// Komponen Alpine untuk dashboard admin.

let uid = 0;
const row = (id = '') => ({ key: ++uid, id: id === null ? '' : String(id) });

/**
 * Dropdown "Pilih Creator" dinamis di form Work.
 * rows[0] selalu tampil; baris tambahan hanya ada saat "Lebih dari Satu?" dicentang.
 *
 * @param {Array<number|string>} initial  id creator terpilih (dari old input atau data work)
 * @param {Object<number, string>} errors  pesan error per indeks (creators.N)
 * @param {boolean} multiple  status checkbox dari old input
 */
export function creatorPicker(initial = [], errors = {}, multiple = false) {
    return {
        rows: (initial.length ? initial : ['']).map((id) => row(id)),
        multiple: multiple || initial.length > 1,
        errors,

        init() {
            if (this.multiple && this.rows.length === 1) this.add();

            this.$watch('multiple', (checked) => {
                if (checked && this.rows.length === 1) this.add();
                if (! checked) this.rows = this.rows.slice(0, 1);
            });
        },

        add() {
            this.rows.push(row());
        },

        remove(index) {
            this.rows.splice(index, 1);
            if (this.rows.length === 1) this.multiple = false;
        },
    };
}

/**
 * Area unggah foto: klik atau seret file, dengan preview.
 *
 * @param {string|null} current  URL foto yang sudah ada (form update)
 */
export function photoInput(current = null) {
    return {
        preview: current,
        fileName: null,
        dragging: false,

        pick(files) {
            const file = files?.[0];
            if (! file) return;

            this.fileName = file.name;
            this.preview = URL.createObjectURL(file);
        },

        drop(event) {
            this.dragging = false;
            if (! event.dataTransfer.files.length) return;

            this.$refs.input.files = event.dataTransfer.files;
            this.pick(event.dataTransfer.files);
        },
    };
}

/**
 * $moveFocus(container, step): pindahkan fokus ke elemen fokusable berikutnya (step 1) atau
 * sebelumnya (step -1) di dalam container, berputar di ujung. Dipakai menu kartu dan dialog hapus.
 */
export function moveFocus(container, step) {
    const items = [...container.querySelectorAll('a[href], button:not([disabled]), input, select, textarea')]
        .filter((el) => el.offsetParent !== null);
    if (! items.length) return;

    const index = items.indexOf(document.activeElement);
    const next = index === -1 ? (step > 0 ? 0 : items.length - 1) : (index + step + items.length) % items.length;
    items[next].focus();
}
