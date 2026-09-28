import './bootstrap';
import Alpine from 'alpinejs';

// Supaya gambar di resources/images ikut di-build dan bisa dipanggil lewat Vite::asset().
import.meta.glob(['../images/**']);

window.Alpine = Alpine;
Alpine.start();
