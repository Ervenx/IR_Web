{{--
    Dialog konfirmasi hapus (Figma 250-1564). Dibuka dengan `deleting = { url, name, trigger }` dari halaman.
    Fokus masuk ke tombol Back, Tab berputar di dalam dialog, Esc/Back/klik di luar menutup dan
    mengembalikan fokus ke tombol menu kartu (trigger).
--}}
@props(['title'])

<div x-show="deleting" x-cloak x-transition.opacity
     x-data="{ close() { const trigger = deleting?.trigger; deleting = null; $nextTick(() => trigger?.focus()) } }"
     @keydown.escape.window="deleting && close()"
     class="fixed inset-0 z-50 flex items-center justify-center bg-black/20 p-4 backdrop-blur-[2.5px]">
    <div role="dialog" aria-modal="true" aria-labelledby="hapus-judul" aria-describedby="hapus-desk" x-ref="dialog"
         @click.outside="deleting && close()"
         @keydown.tab.prevent="$moveFocus($refs.dialog, $event.shiftKey ? -1 : 1)"
         x-effect="deleting && $nextTick(() => $refs.back.focus())"
         class="w-full max-w-[630px] border-3 border-accent-normal bg-neutral-normal p-6 sm:p-10">
        <h2 id="hapus-judul" class="font-heading text-2xl leading-[1.2] font-medium sm:text-[30px]">{{ $title }}</h2>
        <p id="hapus-desk" class="mt-4 max-w-[285px] font-heading text-caption text-neutral-darker">
            <span class="font-medium text-secondary-normal" x-text="deleting?.name"></span> — Data yang dihapus, akan selamanya hilang dari database...
        </p>

        <form method="POST" :action="deleting?.url" class="mt-6 flex flex-wrap justify-end gap-4 sm:gap-[43px]">
            @csrf
            @method('DELETE')
            <button type="button" x-ref="back" @click="close()" class="admin-btn-outline">
                <x-icon name="arrow-left" />
                Back
            </button>
            <button type="submit" class="inline-flex h-[61px] items-center gap-2.5 bg-[#9C0C0C] px-2.5 font-heading text-xl text-neutral-normal transition-colors hover:bg-[#7F0A0A] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#9C0C0C] xl:text-button">
                <x-icon name="trash-2" />
                Delete
            </button>
        </form>
    </div>
</div>
