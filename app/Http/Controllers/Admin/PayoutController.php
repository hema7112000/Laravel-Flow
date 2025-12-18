<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payout;

class PayoutController extends Controller
{
    public function index()
    {
        $payouts = Payout::with(['booking', 'professional.user'])->latest()->paginate(20);
        return view('admin.payouts.index', compact('payouts'));
    }

    public function show(Payout $payout)
    {
        $payout->load(['booking.customer.user', 'professional.user']);
        return view('admin.payouts.show', compact('payout'));
    }
}
