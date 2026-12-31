@extends('layouts.marketing')

@section('title', 'Checkout | DeyvoraSync by Deyvoras')

@section('content')
<section class="checkout-page">
    <div class="container checkout-layout">
        <div class="checkout-copy">
            <p class="eyebrow">DEYVORASYNC CHECKOUT · SECURE PAYMENT</p>
            <h1>Review your<br><em>workspace plan.</em></h1>
            <p>Review your selection, then continue to Stripe's secure checkout.</p>
            <a class="text-link" href="{{ route('home') }}#plans">← Back to plans</a>
        </div>
        <div class="checkout-card">
            <div class="checkout-card-heading"><span class="eyebrow">YOUR SELECTION</span><span class="checkout-payment-status">{{ $stripeEnabled ? 'SECURE CHECKOUT' : 'PAYMENTS NOT ACTIVE' }}</span></div>
            <div class="checkout-plan-summary"><div><h2>{{ $plan['name'] }}</h2><p>{{ $billing === 'yearly' ? 'Annual workspace plan' : 'Monthly workspace plan' }}</p></div><strong>${{ number_format($amount) }}<small> / {{ $billing === 'yearly' ? 'year' : 'month' }}</small></strong></div>
            @if ($stripeEnabled)
                <div class="checkout-payment-note"><span class="eyebrow">PAYMENT DETAILS</span><p>Your card details are entered securely with Stripe. Subscription billing begins after checkout.</p></div>
            @else
                <div class="checkout-payment-note"><span class="eyebrow">PAYMENT DETAILS</span><p>Payments aren’t active yet. Cards won’t be charged.</p></div>
            @endif
            <form method="POST" action="{{ route('checkout.confirm') }}" class="checkout-form">
                @csrf
                <input type="hidden" name="plan" value="{{ $planKey }}">
                <input type="hidden" name="billing" value="{{ $billing }}">
                @if ($errors->any())<div class="form-alert" role="alert">{{ $errors->first() }}</div>@endif
                <div class="checkout-payment-note"><span class="eyebrow">BILLING ACCOUNT</span><p>{{ $user?->name }} · {{ $user?->email }}</p></div>
                <button class="button button-full" type="submit" @disabled(! $stripeEnabled)>Continue to secure checkout <span aria-hidden="true">→</span></button>
            </form>
        </div>
    </div>
</section>
@endsection
