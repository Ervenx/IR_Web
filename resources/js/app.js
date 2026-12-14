import Alpine from 'alpinejs';
import { creatorPicker, moveFocus, photoInput } from './admin';
import { belajarPage } from './belajar/page';

// Supaya gambar di resources/images ikut di-build dan bisa dipanggil lewat Vite::asset().
// Harus eager + ?url: di Vite 8 (Rolldown) glob biasa yang hasilnya tidak dipakai dibuang, sehingga gambar
// tidak masuk manifest dan Vite::asset() gagal (ViteException). Bundle hanya berisi URL, bukan gambarnya.
import.meta.glob(['../images/**'], { eager: true, query: '?url', import: 'default' });

Alpine.data('creatorPicker', creatorPicker);
Alpine.data('photoInput', photoInput);
Alpine.magic('moveFocus', () => moveFocus);
Alpine.data('belajarPage', belajarPage);

window.Alpine = Alpine;
Alpine.start();
