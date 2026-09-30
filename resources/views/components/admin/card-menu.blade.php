{{--
    Menu titik tiga di pojok kartu (Figma 250-1053 / 250-1459). Harus berada di dalam elemen
    dengan x-data berisi `menuOpen`, dan di dalam halaman dengan x-data berisi `deleting`.
    Keyboard: Enter/Space membuka dan fokus pindah ke "Update"; panah atas/bawah berpindah item;
    Esc menutup dan fokus kembali ke tombol; fokus keluar dari menu juga menutupnya.
--}}
@props(['editUrl', 'deleteUrl', 'name'])

<div class="absolute top-2.5 right-2.5" @click.outside="menuOpen = false"
     @keydown.escape="if (menuOpen) { menuOpen = false; $refs.trigger.focus() }"
     @focusout="if (! $el.contains($event.relatedTarget)) menuOpen = false">
    <button type="button" x-ref="trigger" @click="menuOpen = ! menuOpen; menuOpen && $nextTick(() => $refs.menu.querySelector('a, button').focus())"
            :aria-expanded="menuOpen.toString()" aria-expanded="false" aria-haspopup="true"
            class="flex size-[34px] items-center justify-center rounded-full text-secondary-normal hover:bg-neutral-normal/80 focus-visible:outline-2 focus-visible:outline-primary-normal">
        <span class="sr-only">Menu untuk {{ $name }}</span>
        <x-icon name="more-vertical" class="size-[30px]" />
    </button>

    <div x-show="menuOpen" x-cloak x-transition.opacity x-ref="menu"
         @keydown.arrow-down.prevent="$moveFocus($refs.menu, 1)"
         @keydown.arrow-up.prevent="$moveFocus($refs.menu, -1)"
         class="absolute top-0 right-0 w-[137px] rounded-[10px] border border-neutral-dark-hover bg-neutral-normal p-[9px] shadow-sm">
        <a href="{{ $editUrl }}" class="flex items-center justify-between rounded-md p-[6px] font-heading text-[15.74px] leading-[1.2] font-medium text-neutral-dark-active hover:text-secondary-normal focus-visible:text-secondary-normal focus-visible:outline-2 focus-visible:outline-primary-normal">
            Update
            <x-icon name="edit" class="size-[15px]" />
        </a>
        <button type="button" @click="menuOpen = false; deleting = { url: @js($deleteUrl), name: @js($name), trigger: $refs.trigger }"
                class="flex w-full items-center justify-between rounded-md p-[6px] font-heading text-[15.74px] leading-[1.2] font-medium text-neutral-dark-active hover:text-[#9C0C0C] focus-visible:text-[#9C0C0C] focus-visible:outline-2 focus-visible:outline-primary-normal">
            Delete
            <x-icon name="trash-2" class="size-[15px]" />
        </button>
    </div>
</div>
