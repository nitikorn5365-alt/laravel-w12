<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Booking
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-4 rounded bg-red-100 px-4 py-2 text-red-800">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('bookings.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Customer</label>
                        <select name="customer_id" class="mt-1 w-full rounded border-gray-300" required>
                            <option value="">-- select --</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}" @selected(old('customer_id') == $c->id)>
                                    {{ $c->name }} ({{ $c->phone }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Room</label>
                        <select name="room_id" class="mt-1 w-full rounded border-gray-300" required>
                            <option value="">-- select --</option>
                            @foreach($rooms as $r)
                                <option value="{{ $r->id }}" @selected(old('room_id') == $r->id)>
                                    Room {{ $r->room_no }} | {{ $r->room_type }} | {{ number_format($r->price,2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Check-in</label>
                            <input type="date" name="check_in" value="{{ old('check_in') }}"
                                   class="mt-1 w-full rounded border-gray-300" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Check-out</label>
                            <input type="date" name="check_out" value="{{ old('check_out') }}"
                                   class="mt-1 w-full rounded border-gray-300" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nights</label>
                            <input type="number" name="nights" value="{{ old('nights', 1) }}"
                                   min="1" class="mt-1 w-full rounded border-gray-300" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Guests</label>
                            <input type="number" name="guests" value="{{ old('guests', 1) }}"
                                   min="1" class="mt-1 w-full rounded border-gray-300" required>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700">Booking Status</label>
                        <select name="booking_status" class="mt-1 w-full rounded border-gray-300" required>
                            <option value="reserved" @selected(old('booking_status','reserved')=='reserved')>reserved</option>
                            <option value="checked_in" @selected(old('booking_status')=='checked_in')>checked_in</option>
                            <option value="checked_out" @selected(old('booking_status')=='checked_out')>checked_out</option>
                            <option value="cancelled" @selected(old('booking_status')=='cancelled')>cancelled</option>
                        </select>
                    </div>

                    <div class="mt-6 flex gap-2">
                        <button class="rounded bg-green-600 px-4 py-2 text-white hover:bg-green-700" type="submit">
                            Save
                        </button>

                        <a class="rounded bg-gray-200 px-4 py-2 text-gray-800 hover:bg-gray-300"
                           href="{{ route('bookings.index') }}">
                            Back
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>