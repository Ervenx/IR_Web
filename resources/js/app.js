import './bootstrap';
import Alpine from 'alpinejs';
import { creatorPicker, photoInput } from './admin';

// Supaya gambar di resources/images ikut di-build dan bisa dipanggil lewat Vite::asset().
import.meta.glob(['../images/**']);

Alpine.data('creatorPicker', creatorPicker);
Alpine.data('photoInput', photoInput);

window.Alpine = Alpine;
Alpine.start();
