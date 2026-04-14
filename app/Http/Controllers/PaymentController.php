<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;

class PaymentController extends Controller
{
    // Search Function
    public function index(Request $req)
    {
        $s = $req->s;

        $payments = Payment::when($s, function ($query, $s) {
            return $query->where('order_id', 'like', "%$s%")
                ->orWhere('status', 'like', "%$s%");
        })->get();

        return view('Payment', compact('order_id', 'status', 's'));
    }

    // Store Payment
    public function store(Request $req)
    {
        Payment::create([
            'order_id' => $req->order_id,
            'paid_amount' => $req->paid_amount,
            'status' => $req->status
        ]);
        return redirect('')
    }
}
