@extends('layouts.marketing')

@section('title', 'Checkout | Accord by Deyvoras')

@section('content')
<section class="checkout-page">
    <div class="container checkout-layout">
        <div class="checkout-copy">
            <p class="eyebrow">ACCORD CHECKOUT · PAYMENT SETUP PENDING</p>
            <h1>Review your<br><em>workspace plan.</em></h1>
            <p>Review your selection and enter your card details.</p>
            <a class="text-link" href="{{ route('home') }}#plans">← Back to plans</a>
        </div>
        <div class="checkout-card">
            <div class="checkout-card-heading"><span class="eyebrow">YOUR SELECTION</span><span class="checkout-payment-status">PAYMENT NOT ACTIVE</span></div>
            <div class="checkout-plan-summary"><div><h2>{{ $plan['name'] }}</h2><p>{{ $billing === 'yearly' ? 'Annual workspace plan' : 'Monthly workspace plan' }}</p></div><strong>${{ number_format($amount) }}<small> / {{ $billing === 'yearly' ? 'year' : 'month' }}</small></strong></div>
            <div class="checkout-payment-note"><span class="eyebrow">PAYMENT DETAILS</span><p>Card details stay in your browser and are cleared before continuing. Payment processing is not active yet, so you will not be charged.</p></div>
            <form method="POST" action="{{ route('checkout.confirm') }}" class="checkout-form" data-checkout-form novalidate>
                @csrf
                <input type="hidden" name="plan" value="{{ $planKey }}">
                <input type="hidden" name="billing" value="{{ $billing }}">
                @if ($errors->any())<div class="form-alert" role="alert">{{ $errors->first() }}</div>@endif
                <label>Your name<input name="name" value="{{ old('name') }}" autocomplete="name" maxlength="100" required></label>
                <label>Email address<input type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="254" required></label>
                <label>Card number<input type="text" inputmode="numeric" autocomplete="cc-number" data-card-number aria-describedby="card-number-error" placeholder="1234 5678 9012 3456" maxlength="23" required><small class="field-error" id="card-number-error" data-card-number-error hidden></small></label>
                <div class="checkout-card-fields">
                    <label>Expiry date<input type="text" inputmode="numeric" autocomplete="cc-exp" data-card-expiry aria-describedby="card-expiry-error" placeholder="MM / YY" maxlength="7" required><small class="field-error" id="card-expiry-error" data-card-expiry-error hidden></small></label>
                    <label>Security code<input type="password" inputmode="numeric" autocomplete="cc-csc" data-card-cvc aria-describedby="card-cvc-error" placeholder="CVC" maxlength="4" required><small class="field-error" id="card-cvc-error" data-card-cvc-error hidden></small></label>
                </div>
                <button class="button button-full" type="submit">Confirm plan selection <span aria-hidden="true">→</span></button>
            </form>
        </div>
    </div>
</section>
@endsection
