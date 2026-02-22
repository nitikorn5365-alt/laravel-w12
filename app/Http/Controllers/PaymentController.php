<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('booking')->orderByDesc('id')->get();
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $bookings = Booking::orderByDesc('id')->get();
        return view('payments.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => ['required','exists:bookings,id'],
            'method' => ['required','in:cash,transfer,card'],
            'amount' => ['required','numeric','min:0'],
            'payment_status' => ['required','in:pending,paid,failed,refunded'],
            'paid_at' => ['nullable','date'],
        ]);

        Payment::create($validated);
        return redirect()->route('payments.index')->with('success','Payment created');
    }

    public function show(Payment $payment)
    {
        $payment->load('booking');
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $bookings = Booking::orderByDesc('id')->get();
        return view('payments.edit', compact('payment','bookings'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'booking_id' => ['required','exists:bookings,id'],
            'method' => ['required','in:cash,transfer,card'],
            'amount' => ['required','numeric','min:0'],
            'payment_status' => ['required','in:pending,paid,failed,refunded'],
            'paid_at' => ['nullable','date'],
        ]);

        $payment->update($validated);
        return redirect()->route('payments.index')->with('success','Payment updated');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('success','Payment deleted');
    }
}