<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Inertia\Inertia;
use App\Models\Payment;

class PaymentVerificationController extends Controller
{
    public function index(Request $request)
    {
        $lodge = $request->user()->lodge;
        
        $query = Payment::whereHas('contribution', function($q) use ($lodge) {
                $q->where('lodge_id', $lodge->id);
            })
            ->with(['contribution', 'room', 'resident'])
            ->orderBy('id', 'desc');

        if ($request->has('contribution_id')) {
            $query->where('contribution_id', $request->contribution_id);
        }

        $payments = $query->get();
            
        return Inertia::render('Admin/Payments/Index', [
            'payments' => $payments
        ]);
    }

    public function verify(Request $request, Payment $payment)
    {
        $payment->update([
            'status' => 'paid',
        ]);

        return back()->with('success', 'Payment verified successfully.');
    }
}
