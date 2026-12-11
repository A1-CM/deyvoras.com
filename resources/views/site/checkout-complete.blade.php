@extends('layouts.marketing')

@section('title', 'Plan selection | Accord by Deyvoras')

@section('content')
<section class="checkout-page checkout-complete-page">
    <div class="container checkout-complete-card">
        <span class="checkout-success-mark" aria-hidden="true">✓</span>
        <p class="eyebrow">PLAN SELECTION</p>
        @if ($checkout)
            <h1>Your selection is ready, {{ $checkout['name'] }}.</h1>
            <p>You selected <strong>{{ $checkout['plan'] }}</strong> at <strong>${{ number_format($checkout['amount']) }} / {{ $checkout['billing'] === 'yearly' ? 'year' : 'month' }}</strong>.</p>
        @else
            <h1>Review a plan to continue.</h1>
            <p>No plan selection was received.</p>
        @endif
        <p class="checkout-disclosure">Payment processing is not active yet, so no subscription has been started.</p>
        <a class="button" href="{{ route('home') }}#plans">Back to plans <span aria-hidden="true">→</span></a>
    </div>
</section>
@endsection
