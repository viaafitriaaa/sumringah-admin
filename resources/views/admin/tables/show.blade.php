@extends('admin.tables.layout')
@section('title', 'QR Meja '.$table->kode_meja)

@section('content')
    <a href="{{ route('admin.tables.index') }}" class="text-sm font-semibold text-[#9b0f1a] underline print:hidden">Semua QR meja</a>
    <section class="mx-auto mt-4 max-w-md rounded-xl border border-stone-200 bg-white p-5 text-center sm:p-6 print:border-0">
        <p class="text-sm font-bold text-[#9b0f1a]">Warkop Sumringah</p>
        <h1 class="mt-1 wrap-break-word text-3xl font-extrabold">Meja {{ $table->kode_meja }}</h1>
        <p class="mt-2 text-sm">Pindai QR untuk melihat menu dan memesan.</p>
        <img src="{{ route('admin.tables.image', $table) }}" width="420" height="420" alt="QR pemesanan meja {{ $table->kode_meja }}"
            class="mx-auto mt-3 size-auto w-full max-w-64 print:max-w-60">
        <a href="{{ $scanUrl }}" class="block text-sm font-semibold text-[#9b0f1a] underline print:hidden" target="_blank" rel="noopener">Uji tautan pemesanan</a>
    </section>

    <div class="mx-auto mt-4 flex max-w-md flex-wrap justify-center gap-2 print:hidden">
        <a href="{{ route('admin.tables.image', ['meja' => $table, 'download' => 1]) }}" class="rounded-md bg-[#9b0f1a] px-3 py-2 text-sm font-bold text-white hover:bg-red-900">Unduh SVG</a>
        <button type="button" onclick="window.print()" class="cursor-pointer rounded-md border border-stone-300 bg-white px-3 py-2 text-sm font-semibold">Cetak QR</button>
        <form method="post" action="{{ route('admin.tables.update', $table) }}" onsubmit="return confirm('Ganti QR meja? QR yang sudah dicetak akan berhenti berlaku.')">
            @csrf
            @method('PATCH')
            <button class="cursor-pointer rounded-md border border-stone-300 bg-white px-3 py-2 text-sm font-semibold">Ganti QR</button>
        </form>
        <form method="post" action="{{ route('admin.tables.destroy', $table) }}" onsubmit="return confirm('Nonaktifkan QR yang sudah dicetak untuk meja ini?')">
            @csrf
            @method('DELETE')
            <button class="cursor-pointer rounded-md border border-red-200 bg-white px-3 py-2 text-sm font-semibold text-red-800">Nonaktifkan QR</button>
        </form>
    </div>
@endsection
