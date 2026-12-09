@props(['name'])

@if ($name === 'success-mark')
    <img src="{{ asset('customer/success-mark.svg') }}" alt="" aria-hidden="true" {{ $attributes->class(['customer-icon object-contain']) }}>
@else
    <svg aria-hidden="true" focusable="false" data-icon="{{ $name }}" fill="none" stroke="currentColor" stroke-width="1.8"
        stroke-linecap="round" stroke-linejoin="round" {{ $attributes->class(['customer-icon']) }}>
        <use href="{{ asset('customer/icons.svg') }}#{{ $name }}" />
    </svg>
@endif
