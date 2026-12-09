@props(['order', 'timezone'])

@if ($order->dine_in_deadline_at)
    @php($deadline = $order->dine_in_deadline_at->timezone($timezone))
    <p class="mt-3 flex items-start gap-2 rounded border border-warkop bg-tint px-3 py-2 text-xs">
        <x-customer.icon name="clock" class="size-4 text-warkop" />
        <span>Batas makan di tempat 1 jam sejak pembayaran berhasil, hingga
            <time datetime="{{ $deadline->toIso8601String() }}" class="font-bold">{{ $deadline->format('d/m/Y H.i') }} WIB</time>.</span>
    </p>
@endif
