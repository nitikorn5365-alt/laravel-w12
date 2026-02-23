<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Bookings
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded bg-green-100 px-4 py-2 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4 flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    ทั้งหมด: {{ $bookings->count() }} รายการ
                </div>

                @auth
                    <a href="{{ route('bookings.create') }}"
                       class="rounded bg-green-600 px-4 py-2 text-white hover:bg-green-700">
                        + เพิ่มการจอง
                    </a>
                @endauth
            </div>

            <div class="overflow-x-auto bg-white shadow-sm sm:rounded-lg">
                <table class="w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="border px-3 py-2">Booking No</th>
                            <th class="border px-3 py-2">Customer</th>
                            <th class="border px-3 py-2">Room</th>
                            <th class="border px-3 py-2">Check-in</th>
                            <th class="border px-3 py-2">Check-out</th>
                            <th class="border px-3 py-2">Status</th>
                            <th class="border px-3 py-2">Payment</th>
                            <th class="border px-3 py-2">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($bookings as $b)
                        <tr>
                            <td class="border px-3 py-2">{{ $b->booking_no }}</td>
                            <td class="border px-3 py-2">{{ $b->customer->name ?? '-' }}</td>
                            <td class="border px-3 py-2">{{ $b->room->room_no ?? '-' }}</td>
                            <td class="border px-3 py-2">{{ $b->check_in }}</td>
                            <td class="border px-3 py-2">{{ $b->check_out }}</td>
                            <td class="border px-3 py-2">{{ $b->booking_status }}</td>
                            <td class="border px-3 py-2">
                                {{ $b->payment->payment_status ?? 'pending' }}
                            </td>
                            <td class="border px-3 py-2">
                                <div class="flex flex-wrap gap-2">
                                    <a class="rounded bg-blue-600 px-3 py-1 text-white hover:bg-blue-700"
                                       href="{{ route('bookings.show', $b) }}">
                                        detail
                                    </a>

                                    @auth
                                        <a class="rounded bg-amber-500 px-3 py-1 text-white hover:bg-amber-600"
                                           href="{{ route('bookings.edit', $b) }}">
                                            edit
                                        </a>

                                        <form method="POST" action="{{ route('bookings.destroy', $b) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded bg-red-600 px-3 py-1 text-white hover:bg-red-700"
                                                    onclick="return confirm('ลบรายการนี้?')">
                                                delete
                                            </button>
                                        </form>
                                    @endauth
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="border px-3 py-4 text-center text-gray-500" colspan="8">
                                ไม่มีข้อมูล
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>