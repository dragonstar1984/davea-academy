<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class StripeController extends Controller
{
    public function createCheckoutSession(Request $request, Course $course)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $price = $course->discounted_price ?? $course->price;

        $checkoutSession = Session::create([
            'line_items' => [[
                'price_data' => [
                    'currency' => 'ron',
                    'product_data' => [
                        'name' => $course->title,
                    ],
                    'unit_amount' => intval($price * 100),
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.cancel'),
            'metadata' => [
                'user_id' => Auth::id(),
                'course_id' => $course->id,
            ],
        ]);

        return redirect($checkoutSession->url, 303);
    }

    public function checkoutSuccess(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = Session::retrieve($request->get('session_id'));

        return inertia('CheckoutSuccess', [
            'message' => 'Plata a fost procesată cu succes! Accesul la curs a fost activat automat.',
        ]);
    }

    public function checkoutCancel()
    {
        return inertia('CheckoutCancel', [
            'message' => 'Plata a fost anulată.',
        ]);
    }

    public function handleWebhook(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $payload = $request->getContent();
        $sigHeader = $request->header('stripe-signature');

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload,
                $sigHeader,
                env('STRIPE_WEBHOOK_SECRET')
            );
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }

        // Acceptăm toate tipurile de evenimente relevante
        if (in_array($event->type, [
            'checkout.session.completed',
            'checkout.session.async_payment_succeeded',
            'payment_intent.succeeded'
        ])) {
            $session = $event->data->object;
            $this->handleCheckoutSessionCompleted($session);
        }

        return response()->json(['status' => 'success']);
    }

    protected function handleCheckoutSessionCompleted($session)
    {
        $userId = $session->metadata->user_id ?? null;
        $courseId = $session->metadata->course_id ?? null;

        // Dacă metadata lipsește, nu putem continua
        if (!$userId || !$courseId) {
            return;
        }

        $amount = $session->amount_total / 100;

        // Evităm duplicate în tabela purchases
        $existingPurchase = Purchase::where('stripe_session_id', $session->id)->first();
        if ($existingPurchase) {
            return;
        }

        // Salvăm achiziția
        Purchase::create([
            'user_id' => $userId,
            'course_id' => $courseId,
            'amount' => $amount,
            'payment_method' => 'stripe',
            'transaction_id' => $session->id,
            'is_refunded' => false,
            'purchased_at' => now(),
            'stripe_session_id' => $session->id,
            'status' => 'completed',
        ]);

        // Atașăm cursul userului
        $user = User::find($userId);

        if ($user && !$user->courses()->where('course_id', $courseId)->exists()) {
            $user->courses()->attach($courseId);
        }
    }
}
