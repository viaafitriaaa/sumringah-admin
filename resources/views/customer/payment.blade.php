<x-customer.layout title="Pembayaran" page="payment" :customer="$customer" :state="$state">
    <x-customer.header title="Menunggu Pembayaran" :back="route('customer.order', $order->number)" />
    <main id="konten" class="customer-container py-5">
        <p class="mb-3 text-sm">Pesanan sudah disimpan. Pembayaran masih menunggu konfirmasi.</p>
        <x-customer.order-info :order="$order" :timezone="$customer['timeZone']" summary />

        @if ($sandbox)
            <section class="customer-panel mt-4 grid gap-3 bg-tint p-4" aria-labelledby="midtrans-title"
                data-midtrans-payment data-status-url="{{ route('customer.payment.status', $order->number) }}"
                data-qr-url="{{ $order->payment->qr_url }}" data-expires-at="{{ $order->payment->expires_at?->toIso8601String() }}">
                <h2 id="midtrans-title" class="font-heading text-base text-warkop">Pembayaran QRIS</h2>
                @if (session('payment_error'))
                    <p role="alert" class="text-xs font-bold text-warkop">{{ session('payment_error') }}</p>
                @endif
                <div data-payment-code @if (!$order->payment->qr_url || $order->payment->expires_at?->isPast()) hidden @endif
                    class="grid justify-items-center gap-3 rounded-md bg-paper px-3 py-4">
                    <figure data-payment-qr-card data-framed="{{ $framedQr ? 'true' : 'false' }}"
                        class="relative isolate grid w-full max-w-68 justify-items-center gap-3 overflow-hidden rounded-xl border-2 border-ink bg-white px-4 pt-4 pb-3 data-[framed=true]:border-transparent data-[framed=true]:p-0">
                        <div data-payment-qr-brand @if ($framedQr) hidden @endif class="grid w-full gap-3 text-ink">
                            <div class="flex items-center justify-between gap-3 border-b border-rule pb-2">
                                <span class="font-heading text-2xl leading-none font-black tracking-tight">QRIS</span>
                                <img src="{{ $customer['outlet']['logo'] }}" alt="" width="30" height="30"
                                    class="size-7.5 rounded-full object-contain">
                            </div>
                            <p class="text-center text-sm font-extrabold tracking-wide uppercase wrap-break-word">{{ $customer['outlet']['name'] }}</p>
                        </div>
                        <span data-payment-qr-brand @if ($framedQr) hidden @endif aria-hidden="true"
                            class="pointer-events-none absolute top-16 left-0 h-8 w-2 bg-warkop [clip-path:polygon(0_0,100%_24%,100%_76%,0_100%)]"></span>
                        <span data-payment-qr-brand @if ($framedQr) hidden @endif aria-hidden="true"
                            class="pointer-events-none absolute right-0 bottom-0 h-6 w-9 bg-warkop [clip-path:polygon(100%_0,100%_100%,0_100%)]"></span>
                        <img data-payment-image @if ($order->payment->qr_url) src="{{ $order->payment->qr_url }}" @endif
                            width="228" alt="Kode QRIS pesanan" referrerpolicy="no-referrer"
                            class="h-auto w-full bg-white object-contain">
                        <figcaption data-payment-qr-brand @if ($framedQr) hidden @endif
                            class="w-full px-1 text-left text-[10px] text-subtle">Diproses oleh Midtrans</figcaption>
                    </figure>
                    <a href="{{ route('customer.payment.qr.download', $order->number) }}" download
                        class="customer-cta customer-cta--outline px-4">
                        <x-customer.icon name="download" class="size-4" /> Unduh QRIS
                    </a>
                </div>
                <p data-payment-countdown hidden class="text-center text-xs font-bold tabular-nums text-warkop" aria-live="off"></p>
                <p data-payment-message role="status" class="text-xs text-subtle">{{ $order->payment->qr_url ? 'Menunggu pembayaran…' : 'Kode QR belum tersedia. Tekan Coba Lagi.' }}</p>
                <button type="button" data-payment-check class="customer-cta w-full">Cek Status Pembayaran</button>
                <button type="button" data-payment-retry @if ($order->payment->qr_url) hidden @endif class="customer-cta customer-cta--outline w-full">Coba Lagi</button>
                <form method="post" action="{{ route('customer.payment.cancel', $order->number) }}">
                    @csrf
                    <button type="submit" class="customer-cta customer-cta--outline w-full">Batalkan Pesanan</button>
                </form>
            </section>
        @elseif ($simulation)
            <section class="customer-panel mt-4 grid gap-2 bg-tint p-4" aria-labelledby="confirmation-title">
                <h2 id="confirmation-title" class="font-heading text-base text-warkop">Pembayaran QRIS</h2>
                <form method="post" action="{{ route('customer.payment.simulate', $order->number) }}">
                    @csrf
                    <button type="submit" class="customer-cta mt-1 w-full">Konfirmasi Pembayaran</button>
                </form>
                <form method="post" action="{{ route('customer.payment.cancel', $order->number) }}">
                    @csrf
                    <button type="submit" class="customer-cta customer-cta--outline w-full">Batalkan Pesanan</button>
                </form>
            </section>
        @else
            <p class="mt-4 text-sm text-subtle">Layanan pembayaran sedang tidak tersedia.</p>
        @endif
    </main>
</x-customer.layout>
