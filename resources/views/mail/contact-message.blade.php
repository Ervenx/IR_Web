<x-mail::message>
# Pesan baru dari form Contact Us

**Nama:** {{ $senderName }}<br>
**Email:** {{ $senderEmail }}

**Pesan:**

{{ $body }}

<x-mail::subcopy>
Balas email ini untuk langsung menjawab pengirim.
</x-mail::subcopy>
</x-mail::message>
