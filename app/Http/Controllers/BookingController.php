<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['customer','room','payment'])
            ->orderByDesc('id')
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $rooms = Room::orderBy('room_no')->get();

        return view('bookings.create', compact('customers','rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['required','exists:customers,id'],
            'room_id'     => ['required','exists:rooms,id'],
            'check_in'    => ['required','date'],
            'check_out'   => ['required','date','after:check_in'],
            'nights'      => ['required','integer','min:1'],
            'guests'      => ['required','integer','min:1'],
            'booking_status' => ['required','in:reserved,checked_in,cancelled,checked_out'],
        ]);

        $validated['booking_no'] = 'BK'.now()->format('Ymd').'-'.Str::upper(Str::random(5));

        $booking = Booking::create($validated);

        return redirect()->route('bookings.show', $booking)->with('success','Booking created');
    }

    public function show(Booking $booking)
    {
        $booking->load(['customer','room','payment']);
        return view('bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        $customers = Customer::orderBy('name')->get();
        $rooms = Room::orderBy('room_no')->get();

        return view('bookings.edit', compact('booking','customers','rooms'));
    }

    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'customer_id' => ['required','exists:customers,id'],
            'room_id'     => ['required','exists:rooms,id'],
            'check_in'    => ['required','date'],
            'check_out'   => ['required','date','after:check_in'],
            'nights'      => ['required','integer','min:1'],
            'guests'      => ['required','integer','min:1'],
            'booking_status' => ['required','in:reserved,checked_in,cancelled,checked_out'],
        ]);

        $booking->update($validated);

        return redirect()->route('bookings.show', $booking)->with('success','Booking updated');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('bookings.index')->with('success','Booking deleted');
    }
}