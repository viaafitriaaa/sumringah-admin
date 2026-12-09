@props(['order', 'timezone'])

@if ($order->dine_in_deadline_at)
    @php($deadline = $order->dine_in_deadline_at->timezone($timezone))
    <p class="mt-3 rounded border border-warkop bg-tint px-3 py-2 text-xs">
        Batas makan di tempat 1 jam sejak pembayaran berhasil, hingga
        <time datetime="{{ $deadline->toIso8601String() }}" class="font-bold">{{ $deadline->format('d/m/Y H.i') }} WIB</time>.
    </p>
@endif
