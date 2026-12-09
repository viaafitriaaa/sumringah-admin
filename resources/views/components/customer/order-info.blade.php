@props(['order', 'timezone', 'summary' => false])

<dl {{ $attributes->class(['customer-panel divide-y divide-rule px-3 text-[11px] shadow-warkop sm:text-sm']) }}>
    @foreach ([
        ['Nomor Pesanan', $order->number, 'order-number'],
        ['Tanggal & Waktu', $order->created_at->copy()->timezone($timezone)->locale('id')->isoFormat('D MMM YYYY, HH:mm'), 'calendar'],
        ['Nomor Meja', $order->table_code, 'table'],
        ...($summary ? [] : [['Tipe Pesanan', $order->type === 'takeaway' ? 'Bawa pulang' : 'Makan di tempat', 'clipboard']]),
        ['Metode Pembayaran', 'QRIS', 'payment'],
        ...($summary ? [['Total Pembayaran', 'Rp'.\App\Services\Customer\Money::format($order->total_cents), 'wallet']] : []),
    ] as [$label, $value, $icon])
        <div class="flex min-h-9.5 items-center justify-between gap-2 py-1.5">
            <dt class="flex shrink-0 items-center gap-2.5">
                <x-customer.icon :name="$icon" class="size-4.5 text-warkop sm:size-5" />
                <span>{{ $label }}</span>
            </dt>
            <dd @class(['min-w-0 text-right font-bold wrap-anywhere', 'break-all font-mono text-[10px] sm:font-sans sm:text-sm' => $icon === 'order-number'])>{{ $value }}</dd>
        </div>
    @endforeach
</dl>
