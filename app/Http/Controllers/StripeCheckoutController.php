<?php

namespace App\Http\Controllers;

use App\Models\StripeSubscription;
use App\Models\Organization;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StripeCheckoutController extends Controller
{
    private const PLANS = [
        'team' => ['name' => 'Team', 'monthly' => 29, 'yearly' => 290],
        'business' => ['name' => 'Business', 'monthly' => 99, 'yearly' => 990],
    ];

    public function show(Request $request, string $plan): View
    {
        abort_unless(isset(self::PLANS[$plan]), 404);

        $billing = $request->query('billing', 'monthly');
        abort_unless(in_array($billing, ['monthly', 'yearly'], true), 404);

        return view('site.checkout', [
            'planKey' => $plan,
            'plan' => self::PLANS[$plan],
            'billing' => $billing,
            'amount' => self::PLANS[$plan][$billing],
            'stripeEnabled' => filled(config('services.stripe.secret')),
            'user' => $request->user(),
        ]);
    }

    public function create(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user, 401);

        $data = $request->validate([
            'plan' => ['required', Rule::in(array_keys(self::PLANS))],
            'billing' => ['required', Rule::in(['monthly', 'yearly'])],
        ]);

        $secret = config('services.stripe.secret');
        if (! filled($secret)) {
            return back()->withInput()->withErrors(['payment' => 'Payments are being set up. Please try again soon.']);
        }

        $plan = self::PLANS[$data['plan']];
        $amount = $plan[$data['billing']];
        $interval = $data['billing'] === 'yearly' ? 'year' : 'month';

        try {
            $response = Http::asForm()->withToken($secret)->timeout(15)->post('https://api.stripe.com/v1/checkout/sessions', [
                'mode' => 'subscription',
                'success_url' => route('checkout.complete').'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('checkout.show', ['plan' => $data['plan'], 'billing' => $data['billing']]),
                'customer_email' => $user->email,
                'client_reference_id' => (string) $user->organization_id,
                'billing_address_collection' => 'auto',
                'line_items[0][price_data][currency]' => 'usd',
                'line_items[0][price_data][unit_amount]' => $amount * 100,
                'line_items[0][price_data][product_data][name]' => 'DeyvoraSync '.$plan['name'].' workspace',
                'line_items[0][price_data][recurring][interval]' => $interval,
                'line_items[0][quantity]' => 1,
                'metadata[plan]' => $data['plan'],
                'metadata[billing]' => $data['billing'],
                'metadata[organization_id]' => $user->organization_id,
                'metadata[customer_name]' => $user->name,
                'metadata[customer_email]' => $user->email,
                'subscription_data[metadata][organization_id]' => $user->organization_id,
                'subscription_data[metadata][plan]' => $data['plan'],
                'subscription_data[metadata][billing]' => $data['billing'],
                'subscription_data[metadata][customer_name]' => $user->name,
                'subscription_data[metadata][customer_email]' => $user->email,
            ]);
        } catch (ConnectionException $exception) {
            Log::warning('Stripe Checkout connection failed.', ['message' => $exception->getMessage()]);

            return back()->withInput()->withErrors(['payment' => 'Secure checkout is temporarily unavailable. Please try again.']);
        }

        if (! $response->successful() || ! is_string($response->json('url'))) {
            Log::error('Stripe Checkout session could not be created.', ['status' => $response->status(), 'error' => $response->json('error.message')]);

            return back()->withInput()->withErrors(['payment' => 'Secure checkout could not be started. Please try again.']);
        }

        return redirect()->away($response->json('url'));
    }

    public function complete(Request $request): View
    {
        $checkout = null;
        $sessionId = $request->query('session_id');
        $secret = config('services.stripe.secret');

        if (is_string($sessionId) && preg_match('/^cs_(test|live)_[A-Za-z0-9]+$/', $sessionId) && filled($secret)) {
            try {
                $response = Http::withToken($secret)->timeout(15)->get('https://api.stripe.com/v1/checkout/sessions/'.rawurlencode($sessionId), [
                    'expand' => ['subscription'],
                ]);
                $session = $response->json();
                $subscriptionStatus = $session['subscription']['status'] ?? null;

                if ($response->successful()
                    && ($session['mode'] ?? null) === 'subscription'
                    && ($session['status'] ?? null) === 'complete'
                    && in_array($session['payment_status'] ?? null, ['paid', 'no_payment_required'], true)
                    && in_array($subscriptionStatus, ['active', 'trialing'], true)
                    && isset(self::PLANS[$session['metadata']['plan'] ?? ''])
                    && in_array($session['metadata']['billing'] ?? null, ['monthly', 'yearly'], true)) {
                    $planKey = $session['metadata']['plan'];
                    $billing = $session['metadata']['billing'];
                    $checkout = [
                        'name' => $session['metadata']['customer_name'] ?? $session['customer_details']['name'] ?? 'there',
                        'plan' => self::PLANS[$planKey]['name'],
                        'billing' => $billing,
                        'amount' => self::PLANS[$planKey][$billing],
                    ];
                }
            } catch (ConnectionException $exception) {
                Log::warning('Stripe Checkout session could not be verified.', ['message' => $exception->getMessage()]);
            }
        }

        return view('site.checkout-complete', ['checkout' => $checkout]);
    }

    public function webhook(Request $request): \Illuminate\Http\Response
    {
        $secret = config('services.stripe.webhook_secret');
        abort_unless(filled($secret), 503, 'Stripe webhook is not configured.');

        $payload = $request->getContent();
        $signatureHeader = $request->header('Stripe-Signature', '');
        $timestamp = null;
        $signatures = [];

        foreach (explode(',', $signatureHeader) as $part) {
            [$key, $value] = array_pad(explode('=', trim($part), 2), 2, null);
            if ($key === 't' && ctype_digit((string) $value)) $timestamp = (int) $value;
            if ($key === 'v1' && is_string($value)) $signatures[] = $value;
        }

        abort_unless($timestamp && abs(time() - $timestamp) <= 300, 400, 'Invalid Stripe signature.');
        $expected = hash_hmac('sha256', $timestamp.'.'.$payload, $secret);
        abort_unless(collect($signatures)->contains(fn (string $signature) => hash_equals($expected, $signature)), 400, 'Invalid Stripe signature.');

        $event = json_decode($payload, true);
        abort_unless(is_array($event) && is_string($event['type'] ?? null), 400, 'Invalid Stripe event.');

        if (in_array($event['type'], ['customer.subscription.created', 'customer.subscription.updated', 'customer.subscription.deleted'], true)) {
            $subscription = $event['data']['object'] ?? [];
            $metadata = $subscription['metadata'] ?? [];
            $planKey = $metadata['plan'] ?? null;
            $billing = $metadata['billing'] ?? null;

            if (is_string($subscription['id'] ?? null)
                && isset(self::PLANS[$planKey ?? ''])
                && in_array($billing, ['monthly', 'yearly'], true)) {
                StripeSubscription::updateOrCreate(
                    ['stripe_subscription_id' => $subscription['id']],
                    [
                        'organization_id' => Organization::query()->whereKey($metadata['organization_id'] ?? 0)->value('id'),
                        'stripe_customer_id' => $subscription['customer'] ?? null,
                        'customer_name' => $metadata['customer_name'] ?? null,
                        'customer_email' => $metadata['customer_email'] ?? null,
                        'plan' => $planKey,
                        'billing' => $billing,
                        'status' => $subscription['status'] ?? 'incomplete',
                        'currency' => $subscription['currency'] ?? 'usd',
                        'current_period_end' => isset($subscription['current_period_end'])
                            ? Carbon::createFromTimestampUTC((int) $subscription['current_period_end'])
                            : null,
                        'cancel_at_period_end' => (bool) ($subscription['cancel_at_period_end'] ?? false),
                    ],
                );
            }
        }

        return response()->noContent();
    }
}
