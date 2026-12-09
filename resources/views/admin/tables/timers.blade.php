<ul class="divide-y divide-stone-200 border-t border-stone-200">
    @forelse ($timers as $order)
        @php($deadline = $order->dine_in_deadline_at->timezone(config('customer.timezone')))
        <li class="grid gap-2 py-3 text-sm sm:grid-cols-[1fr_auto_auto] sm:items-center sm:gap-4">
            <div class="min-w-0">
                <p class="wrap-break-word font-bold">Meja {{ $order->table_code }}</p>
                <p class="wrap-break-word text-xs text-stone-600">{{ $order->number }}</p>
            </div>
            <div>
                <p role="timer" data-dine-in-deadline="{{ $deadline->toIso8601String() }}"
                    @class(['font-bold tabular-nums', 'text-red-800' => $deadline->isPast()])>
                    {{ $deadline->isPast() ? 'Waktu habis' : 'Sedang berlangsung' }}
                </p>
                <time datetime="{{ $deadline->toIso8601String() }}" class="text-xs text-stone-600">{{ $deadline->format('d/m/Y H.i') }} WIB</time>
            </div>
            <form method="post" action="{{ route('admin.tables.timers.close', $order) }}">
                @csrf
                @method('PATCH')
                <button class="cursor-pointer rounded-md border border-stone-300 px-3 py-2 text-sm font-semibold hover:bg-stone-100" aria-label="Akhiri pemantauan {{ $order->number }}">Akhiri pemantauan</button>
            </form>
        </li>
    @empty
        <li class="pt-3 text-sm text-stone-600">Belum ada pesanan yang sedang dipantau.</li>
    @endforelse
</ul>
