<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;

class PaymentController 
{
    public function index(Request $request)
    {
        $user = $request->user();

        // plan diambil dari query: ?plan=1-month
        $planKey = $request->query('plan', '1-month');

        // daftar paket sementara (bisa dipindah ke config nanti)
        $plans = [
            '1-month' => [
                'name'        => '1 Month',
                'description' => 'Akses semua materi selama 1 bulan.',
                'price'       => 50000,
                'duration'    => 30,
            ],
            '3-month' => [
                'name'        => '3 Months',
                'description' => 'Belajar lebih hemat selama 3 bulan.',
                'price'       => 139000,
                'duration'    => 90,
            ],
            '5-month' => [
                'name'        => '5 Months',
                'description' => 'Paket intensif 5 bulan belajar.',
                'price'       => 247000,
                'duration'    => 150,
            ],
            '1-year' => [
                'name'        => '1 Year',
                'description' => 'Akses setahun penuh dengan harga spesial.',
                'price'       => 512000,
                'duration'    => 365,
            ],
        ];

        if (!array_key_exists($planKey, $plans)) {
            $planKey = '1-month'; // default fallback
        }

        $selectedPlan = $plans[$planKey];

        return view('user.payment.index', [
            'user'         => $user,
            'planKey'      => $planKey,
            'selectedPlan' => $selectedPlan,
        ]);

        
    }

    public function gateway(Request $request, Subscription $subscription)
    {
        $user = $request->user();

        return view('user.payment.gateway', [
            'user'         => $user,
            'subscription' => $subscription,
        ]);
    }
}
