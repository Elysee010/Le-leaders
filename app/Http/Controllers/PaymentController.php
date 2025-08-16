<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function showPaymentForm(Request $request)
    {
        $paymentMethod = $request->query('method', 'mtn');
        $packId = $request->query('pack_id', 'essentiel');
        $amount = $request->query('amount', 500000); // Montant initial, modifiable dans le formulaire
        $currency = $request->query('currency', 'XOF');

        $paymentMethodImages = [
            'mtn' => '/images/mtn.jpeg',
            'moov' => '/images/moov.png',
            'celtis' => '/images/celtis.png',
            'paypal' => '/images/paypal.jpeg',
            'visa' => '/images/visa.jpeg'
        ];

        $paymentMethodImage = $paymentMethodImages[$paymentMethod] ?? '/images/mtn.jpeg';

        return view('payment-form', compact('paymentMethod', 'packId', 'amount', 'currency', 'paymentMethodImage'));
    }

    public function showPaypalForm(Request $request)
    {
        $paymentMethod = 'paypal';
        $packId = $request->query('pack_id', 'essentiel');
        $amount = $request->query('amount', 500000); // Montant initial, modifiable dans le formulaire
        $currency = $request->query('currency', 'USD');

        return view('payment-paypal', compact('paymentMethod', 'packId', 'amount', 'currency'));
    }

    public function showVisaForm(Request $request)
    {
        $paymentMethod = 'visa';
        $packId = $request->query('pack_id', 'essentiel');
        $amount = $request->query('amount', 500000); // Montant initial, modifiable dans le formulaire
        $currency = $request->query('currency', 'USD');

        return view('payment-visa', compact('paymentMethod', 'packId', 'amount', 'currency'));
    }

    public function processPayment(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|string|in:mtn,moov,celtis,paypal,visa',
            'pack_id' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'phone_number' => 'required_if:payment_method,mtn,moov,celtis|string',
            'paypal_email' => 'required_if:payment_method,paypal|email',
            'cardholder_name' => 'required_if:payment_method,visa|string',
            'card_number' => 'required_if:payment_method,visa|string',
            'expiry_date' => 'required_if:payment_method,visa|string',
            'cvv' => 'required_if:payment_method,visa|string',
        ]);

        // Utiliser le montant saisi dans le formulaire
        $paymentMethod = $request->input('payment_method');
        $packId = $request->input('pack_id');
        $amount = $request->input('amount'); // Montant du formulaire, non celui de l'URL

        // Logique de traitement du paiement (simulation)
        // Intégrez ici les API de paiement réelles (PayPal, Stripe, Mobile Money)
        return redirect()->route('home')->with('success', 'Paiement de ' . $amount . ' ' . $request->input('currency') . ' effectué avec succès pour le pack ' . $packId . ' via ' . $paymentMethod . '.');
    }
}
