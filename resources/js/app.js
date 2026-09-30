import './bootstrap';
import Alpine from 'alpinejs';
import { creatorPicker, photoInput } from './admin';
import { belajarPage } from './belajar/page';

// Supaya gambar di resources/images ikut di-build dan bisa dipanggil lewat Vite::asset().
import.meta.glob(['../images/**']);

Alpine.data('creatorPicker', creatorPicker);
Alpine.data('photoInput', photoInput);
Alpine.data('belajarPage', belajarPage);

window.Alpine = Alpine;
Alpine.start();
