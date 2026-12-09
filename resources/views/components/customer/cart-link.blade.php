
@props(['token'])

<aside data-cart-link hidden class="sticky bottom-0 z-20 mt-auto bg-paper px-3 pb-[max(12px,env(safe-area-inset-bottom))] pt-2 sm:px-6">
    <a href="{{ route('customer.cart', ['token' => $token]) }}" class="customer-cta flex min-h-11 w-full justify-between px-3">
        <span class="text-left leading-tight">
            <small class="block text-[10px] font-normal text-white/90">Total sementara</small>
            <strong data-cart-subtotal class="customer-price"></strong>
        </span>
        <span>CHECK OUT (<span data-cart-count>0</span>)</span>
    </a>
</aside>
