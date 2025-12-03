<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;

class PurchaseController 
{
    /**
     * Halaman "My Purchase"
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $purchases = Subscription::where('user_id', $user->id)
            ->latest()
            ->get();

        // view: resources/views/user/purchase/index.blade.php
        return view('user.purchase.index', compact('purchases'));
    }

    /**
     * Konfirmasi & buat tagihan langganan.
     * Dipanggil dari halaman Payment (form POST).
     */
    public function startSubscription(Request $request)
    {
        $user = $request->user();

        // plan dikirim dari form hidden input di halaman payment
        // nilai kemungkinan: 1-month, 3-month, 5-month, 1-year
        $planKey = $request->input('plan', '1-month');

        // mapping plan ke harga & label
        $plans = [
            '1-month' => [
                'price' => 50000,
                'label' => '1 Month',
            ],
            '3-month' => [
                'price' => 139000,
                'label' => '3 Months',
            ],
            '5-month' => [
                'price' => 247000,
                'label' => '5 Months',
            ],
            '1-year'  => [
                'price' => 512000,
                'label' => '1 Year',
            ],
        ];

        // kalau plan tidak valid, fallback ke 1-month
        if (!array_key_exists($planKey, $plans)) {
            $planKey = '1-month';
        }

        $plan = $plans[$planKey];

                $adminFee   = 1000;
        $grandTotal = $plan['price'] + $adminFee;


        // buat record subscription dengan status pending
        $subscription = Subscription::create([
            'user_id'        => $user->id,
            'order_number'   => strtoupper(uniqid()),
            'total'          => $grandTotal,    // ⬅️ sudah termasuk admin 1.000
            'payment_method' => 'dana',         // sementara hardcode
            'status'         => 'success',
            'paid_at'        => null,
        ]);

        // ⬇️ Setelah tagihan dibuat, arahkan ke halaman Payment Page yang kamu desain
        // pastikan route ini ada:
        // Route::get('/payment/gateway/{subscription}', [PaymentController::class, 'gateway'])
        //      ->name('payment.gateway');
        return redirect()->route('payment.gateway', $subscription->id);
    }

    public function processPayment(Request $request)
{
    // Asumsi ada parameter dari form atau API pembayaran
    $paymentStatus = 'success'; // Misal status pembayaran berhasil

    // Temukan langganan yang sesuai dan ubah statusnya
    $subscription = Subscription::where('order_number', $request->order_number)->first();

    if ($subscription) {
        $subscription->status = $paymentStatus;
        $subscription->paid_at = now(); // Update waktu bayar
        $subscription->save();
    }

    return redirect()->route('my.purchase')->with('success', 'Pembayaran berhasil!');
}

}
