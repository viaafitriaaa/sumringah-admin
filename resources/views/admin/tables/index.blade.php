@extends('admin.tables.layout')
@section('title', 'QR Meja & Timer')

@section('content')
    <h1 class="text-2xl font-extrabold text-[#9b0f1a]">QR Meja &amp; Timer</h1>
    <section id="timer" class="mt-5 rounded-xl border border-stone-200 bg-white p-4 sm:p-5" aria-labelledby="timer-title">
        <h2 id="timer-title" class="text-lg font-bold">Timer makan di tempat</h2>
        <p class="mt-1 text-sm text-stone-600">Pesanan di bawah Rp30.000 mendapat 1 jam sejak pembayaran berhasil. Akhiri pemantauan setelah pelanggan selesai.</p>
        <div class="mt-4" data-dine-in-timers="{{ route('admin.tables.timers') }}">
            @include('admin.tables.timers')
        </div>
    </section>

    <section class="mt-5 rounded-xl border border-stone-200 bg-white p-4 sm:p-5" aria-labelledby="qr-title">
        <h2 id="qr-title" class="text-lg font-bold">QR per meja</h2>
        <ul class="mt-3 divide-y divide-stone-200">
            @forelse ($tables as $table)
                <li class="flex flex-wrap items-center justify-between gap-3 py-3">
                    <div class="min-w-0">
                        <p class="wrap-break-word font-bold">{{ $table->kode_meja }}</p>
                        <p class="text-sm text-stone-600">{{ $table->area }} · {{ $table->qr_token ? 'QR aktif' : 'QR belum aktif' }}</p>
                    </div>
                    @if ($table->qr_token)
                        <a href="{{ route('admin.tables.show', $table) }}" class="rounded-md border border-[#9b0f1a] px-3 py-2 text-sm font-bold text-[#9b0f1a] hover:bg-red-50" aria-label="Kelola QR meja {{ $table->kode_meja }}">Kelola QR</a>
                    @else
                        <form method="post" action="{{ route('admin.tables.store', $table) }}">
                            @csrf
                            <button class="cursor-pointer rounded-md bg-[#9b0f1a] px-3 py-2 text-sm font-bold text-white hover:bg-red-900" aria-label="Buat QR meja {{ $table->kode_meja }}">Buat QR</button>
                        </form>
                    @endif
                </li>
            @empty
                <li class="py-3 text-sm text-stone-600">Belum ada meja terdaftar.</li>
            @endforelse
        </ul>
    </section>

    <script>
        const monitor = document.querySelector('[data-dine-in-timers]');

        function updateTimers() {
            for (const timer of monitor.querySelectorAll('[data-dine-in-deadline]')) {
                const seconds = Math.max(0, Math.ceil((Date.parse(timer.dataset.dineInDeadline) - Date.now()) / 1000));
                const minutes = String(Math.floor(seconds / 60)).padStart(2, '0');
                const remainder = String(seconds % 60).padStart(2, '0');
                timer.textContent = seconds ? `${minutes}:${remainder} tersisa` : 'Waktu habis';
                timer.classList.toggle('text-red-800', seconds === 0);
            }
        }

        let refreshing = false;
        async function refreshMonitoring() {
            if (refreshing || document.hidden || monitor.contains(document.activeElement)) return;
            refreshing = true;
            try {
                const response = await fetch(monitor.dataset.dineInTimers, { signal: AbortSignal.timeout(8000) });
                if (response.ok && !response.redirected) {
                    const html = await response.text();
                    if (!monitor.contains(document.activeElement)) {
                        monitor.innerHTML = html;
                        updateTimers();
                    }
                }
            } catch {
                // Existing countdowns remain available while the connection recovers.
            } finally {
                refreshing = false;
            }
        }

        updateTimers();
        setInterval(updateTimers, 1000);
        setInterval(refreshMonitoring, 30000);
        document.addEventListener('visibilitychange', refreshMonitoring);
    </script>
@endsection
