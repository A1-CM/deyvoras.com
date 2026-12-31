@extends('layouts.marketing')

@section('title', 'Plan selection | DeyvoraSync by Deyvoras')

@section('content')
<section class="checkout-page checkout-complete-page">
    <div class="container checkout-complete-card">
        <span class="checkout-success-mark" aria-hidden="true">✓</span>
        <p class="eyebrow">{{ $checkout ? 'PAYMENT COMPLETE' : 'CHECKOUT STATUS' }}</p>
        @if ($checkout)
            <h1>Your subscription is active, {{ $checkout['name'] }}.</h1>
            <p>Stripe confirms your <strong>{{ $checkout['plan'] }}</strong> subscription at <strong>${{ number_format($checkout['amount']) }} / {{ $checkout['billing'] === 'yearly' ? 'year' : 'month' }}</strong>.</p>
        @else
            <h1>We couldn’t confirm checkout.</h1>
            <p>Your payment has not been confirmed. Please review your plan and try again.</p>
        @endif
        <a class="button" href="{{ route('home') }}#plans">Back to plans <span aria-hidden="true">→</span></a>
    </div>
</section>
@endsection
