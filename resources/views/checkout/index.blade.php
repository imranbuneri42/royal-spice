@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<x-page-hero title="Checkout" image="photo-1504674900247-0877df9cc836" />
<section class="section">
    <div class="container">
        <form method="POST" action="{{ route('checkout.store') }}" class="row g-4" id="checkoutForm">
            @csrf
            <div class="col-lg-7">
                <div class="panel">
                    <h4 class="mb-3">Your details</h4>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="customer_name">Full name</label><input id="customer_name" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name', $user->name ?? '') }}" required></div>
                        <div class="col-md-6"><label class="form-label" for="phone">Phone</label><input id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone ?? '') }}" required></div>
                        <div class="col-12"><label class="form-label" for="email">Email</label><input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email ?? '') }}" required></div>
                        <div class="col-12"><label class="form-label" for="order_type">Order type</label>
                            <select id="order_type" name="order_type" class="form-select">
                                @foreach(['delivery' => 'Delivery', 'pickup' => 'Pickup from restaurant', 'dine_in' => 'Dine in'] as $v => $l)<option value="{{ $v }}" @selected(old('order_type', 'delivery') === $v)>{{ $l }}</option>@endforeach
                            </select></div>
                        <div class="col-12" id="addressBox"><label class="form-label" for="delivery_address">Delivery address</label><textarea id="delivery_address" name="delivery_address" rows="2" class="form-control @error('delivery_address') is-invalid @enderror">{{ old('delivery_address', $user->address ?? '') }}</textarea></div>
                        <div class="col-12"><label class="form-label" for="notes">Notes (optional)</label><textarea id="notes" name="notes" rows="2" class="form-control">{{ old('notes') }}</textarea></div>
                    </div>
                    <h4 class="mt-4 mb-3">Payment method</h4>
                    <div class="d-grid gap-2">
                        <label class="rs-card p-3 d-flex gap-3 align-items-center" id="payCod"><input class="form-check-input mt-0" type="radio" name="payment_method" value="cod" @checked(old('payment_method', 'cod') === 'cod')> <span><strong>Cash on Delivery</strong><br><small class="text-muted-soft">Pay the rider when your order arrives.</small></span></label>
                        <label class="rs-card p-3 d-flex gap-3 align-items-center" id="payCash"><input class="form-check-input mt-0" type="radio" name="payment_method" value="cash_at_restaurant" @checked(old('payment_method') === 'cash_at_restaurant')> <span><strong>Cash at Restaurant</strong><br><small class="text-muted-soft">Pay at the counter or table (pickup and dine-in).</small></span></label>
                        <label class="rs-card p-3 d-flex gap-3 align-items-center {{ $onlineEnabled ? '' : 'opacity-50' }}"><input class="form-check-input mt-0" type="radio" name="payment_method" value="online" @disabled(!$onlineEnabled)> <span><strong>Online Payment</strong><br><small class="text-muted-soft">{{ $onlineEnabled ? 'Pay securely online.' : 'Unavailable: online payment requires a payment gateway to be integrated.' }}</small></span></label>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="panel">
                    <h4 class="mb-3">Order Summary</h4>
                    @foreach($cart['items'] as $item)
                        <div class="summary-line"><span>{{ $item->quantity }} &times; {{ $item->food->name }}</span><span>PKR {{ number_format($item->food->final_price * $item->quantity) }}</span></div>
                    @endforeach
                    <hr class="border-secondary">
                    <div class="summary-line"><span>Subtotal</span><span>PKR {{ number_format($cart['subtotal']) }}</span></div>
                    <div class="summary-line"><span>Tax ({{ rtrim(rtrim(number_format($cart['tax_percent'], 2), '0'), '.') }}%)</span><span>PKR {{ number_format($cart['tax']) }}</span></div>
                    <div class="summary-line total"><span>Total</span><span class="text-gold">PKR {{ number_format($cart['total']) }}</span></div>
                    <button type="submit" class="btn btn-gold btn-lg w-100 mt-3">Place Order</button>
                    <a href="{{ route('cart.index') }}" class="d-block text-center mt-3 small">Back to cart</a>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
@push('scripts')
<script>
(function () {
    const type = document.getElementById('order_type'), addr = document.getElementById('addressBox');
    const cod = document.querySelector('input[value=cod]'), cash = document.querySelector('input[value=cash_at_restaurant]');
    function sync() {
        const delivery = type.value === 'delivery';
        addr.style.display = delivery ? '' : 'none';
        cod.disabled = !delivery; cash.disabled = delivery;
        document.getElementById('payCod').style.opacity = delivery ? 1 : .45;
        document.getElementById('payCash').style.opacity = delivery ? .45 : 1;
        const active = delivery ? cod : cash;
        if (!document.querySelector('input[name=payment_method]:checked:not(:disabled)')) active.checked = true;
    }
    type.addEventListener('change', sync); sync();
})();
</script>
@endpush
