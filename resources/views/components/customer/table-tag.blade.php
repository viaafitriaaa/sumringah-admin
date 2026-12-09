@props(['number'])

<p {{ $attributes->class(['flex min-h-9.25 items-center justify-center gap-2 rounded-[10px] bg-table px-2 text-center text-xs font-semibold']) }}>
    <x-customer.icon name="table" class="size-4 text-warkop" />
    @if ($number)
        <span>Nomor Meja: {{ $number }}</span>
    @else
        <a href="{{ route('customer.home') }}#pilih-meja" class="underline underline-offset-2">Pilih nomor meja</a>
    @endif
</p>
