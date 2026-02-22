<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::orderByDesc('id')->get();
        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_no'   => ['required','string','max:20','unique:rooms,room_no'],
            'room_type' => ['required','string','max:50'],
            'price'     => ['required','numeric','min:0'],
            'capacity'  => ['required','integer','min:1'],
            'status'    => ['required','in:available,occupied,maintenance'],
        ]);

        Room::create($validated);
        return redirect()->route('rooms.index')->with('success','Room created');
    }

    public function show(Room $room)
    {
        $room->load('bookings');
        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_no'   => ['required','string','max:20','unique:rooms,room_no,'.$room->id],
            'room_type' => ['required','string','max:50'],
            'price'     => ['required','numeric','min:0'],
            'capacity'  => ['required','integer','min:1'],
            'status'    => ['required','in:available,occupied,maintenance'],
        ]);

        $room->update($validated);
        return redirect()->route('rooms.index')->with('success','Room updated');
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->route('rooms.index')->with('success','Room deleted');
    }
}