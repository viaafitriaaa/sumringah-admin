@props(['path' => null, 'alt' => 'Warkop Sumringah'])

<img src="{{ app(\App\Services\Customer\Catalog::class)->outletLogo($path) }}" alt="{{ $alt }}" {{ $attributes }}>
