<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    รายละเอียดการจอง
                </h2>
                <p class="text-sm text-gray-600">
                    Booking No: <span class="font-medium">{{ $booking->booking_no }}</span>
                </p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('bookings.edit', $booking) }}"
                   class="rounded bg-amber-500 px-4 py-2 text-white hover:bg-amber-600">
                    แก้ไข
                </a>

                <a href="{{ route('bookings.index') }}"
                   class="rounded bg-gray-200 px-4 py-2 text-gray-800 hover:bg-gray-300">
                    กลับ
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            {{-- Booking Information --}}
            <div class="mb-4 bg-white shadow-sm sm:rounded-lg">
                <div class="border-b px-6 py-4">
                    <h3 class="font-semibold text-gray-800">ข้อมูลการจอง</h3>
                </div>

                <div class="px-6 py-4">
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                        <div>
                            <div class="text-sm text-gray-500">วันที่เข้า</div>
                            <div class="font-medium">{{ $booking->check_in }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">วันที่ออก</div>
                            <div class="font-medium">{{ $booking->check_out }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">จำนวนคืน</div>
                            <div class="font-medium">{{ $booking->nights }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">จำนวนผู้เข้าพัก</div>
                            <div class="font-medium">{{ $booking->guests }}</div>
                        </div>

                        <div>
                            <div class="text-sm text-gray-500">สถานะการจอง</div>
                            <span class="inline-flex rounded px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800">
                                {{ strtoupper($booking->booking_status) }}
                            </span>
                        </div>

                        <div>
                            <div class="text-sm text-gray-500">วันที่สร้าง</div>
                            <div class="font-medium">{{ $booking->created_at }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Customer Information --}}
            <div class="mb-4 bg-white shadow-sm sm:rounded-lg">
                <div class="border-b px-6 py-4">
                    <h3 class="font-semibold text-gray-800">ข้อมูลลูกค้า</h3>
                </div>

                <div class="px-6 py-4">
                    @if($booking->customer)
                        <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                            <div>
                                <div class="text-sm text-gray-500">ชื่อ</div>
                                <div class="font-medium">{{ $booking->customer->name }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">เบอร์</div>
                                <div class="font-medium">{{ $booking->customer->phone }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">อีเมล</div>
                                <div class="font-medium">{{ $booking->customer->email ?? '-' }}</div>
                            </div>
                        </div>
                    @else
                        <div class="text-gray-500">ไม่พบข้อมูลลูกค้า</div>
                    @endif
                </div>
            </div>

            {{-- Room Information --}}
            <div class="mb-4 bg-white shadow-sm sm:rounded-lg">
                <div class="border-b px-6 py-4">
                    <h3 class="font-semibold text-gray-800">ข้อมูลห้องพัก</h3>
                </div>

                <div class="px-6 py-4">
                    @if($booking->room)
                        <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                            <div>
                                <div class="text-sm text-gray-500">เลขห้อง</div>
                                <div class="font-medium">{{ $booking->room->room_no }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">ประเภท</div>
                                <div class="font-medium">{{ $booking->room->room_type }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">ราคา/คืน</div>
                                <div class="font-medium">{{ number_format($booking->room->price, 2) }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">ความจุ</div>
                                <div class="font-medium">{{ $booking->room->capacity }} คน</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">สถานะห้อง</div>
                                <span class="inline-flex rounded px-2 py-1 text-xs font-semibold bg-gray-800 text-white">
                                    {{ strtoupper($booking->room->status) }}
                                </span>
                            </div>
                        </div>
                    @else
                        <div class="text-gray-500">ไม่พบข้อมูลห้องพัก</div>
                    @endif
                </div>
            </div>

            {{-- Payment Information --}}
            <div class="mb-4 bg-white shadow-sm sm:rounded-lg">
                <div class="border-b px-6 py-4">
                    <h3 class="font-semibold text-gray-800">ข้อมูลการชำระเงิน</h3>
                </div>

                <div class="px-6 py-4">
                    @if($booking->payment)
                        <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                            <div>
                                <div class="text-sm text-gray-500">วิธีชำระ</div>
                                <div class="font-medium">{{ strtoupper($booking->payment->method) }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">จำนวนเงิน</div>
                                <div class="font-medium">{{ number_format($booking->payment->amount, 2) }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">สถานะ</div>
                                <span class="inline-flex rounded px-2 py-1 text-xs font-semibold bg-green-100 text-green-800">
                                    {{ strtoupper($booking->payment->payment_status) }}
                                </span>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">วันที่ชำระ</div>
                                <div class="font-medium">{{ $booking->payment->paid_at ?? '-' }}</div>
                            </div>
                        </div>
                    @else
                        <div class="text-gray-600">
                            ยังไม่มีข้อมูลการชำระเงิน
                        </div>

                        <div class="mt-3">
                            <a href="{{ route('payments.create', ['booking_id' => $booking->id]) }}"
                               class="inline-flex rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                                เพิ่มการชำระเงิน
                            </a>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>