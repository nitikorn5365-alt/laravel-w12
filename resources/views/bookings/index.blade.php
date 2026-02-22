@extends('layouts.app')

@section('title','Bookings')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">รายการจอง (Bookings)</h3>
        <small class="text-muted">แสดงรายการจองทั้งหมด พร้อมข้อมูลลูกค้า ห้อง และการชำระเงิน</small>
    </div>

    <a href="{{ route('bookings.create') }}" class="btn btn-success">
        + เพิ่มการจอง
    </a>
</div>

{{-- Alert --}}
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>ตารางรายการจอง</strong>
        <span class="text-muted">ทั้งหมด: {{ $bookings->count() }} รายการ</span>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width:140px;">Booking No</th>
                        <th>ลูกค้า</th>
                        <th style="width:140px;">เบอร์</th>
                        <th style="width:120px;">ห้อง</th>
                        <th style="width:140px;">ประเภท</th>
                        <th style="width:110px;">เข้า</th>
                        <th style="width:110px;">ออก</th>
                        <th style="width:80px;">คืน</th>
                        <th style="width:80px;">คน</th>
                        <th style="width:140px;">ชำระเงิน</th>
                        <th style="width:120px;">สถานะจอง</th>
                        <th style="width:260px;">จัดการ</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($bookings as $b)
                    @php
                        $pay = $b->payment; // อาจเป็น null (เพราะ left join concept)
                        $paymentStatus = $pay->payment_status ?? 'pending';
                        $bookingStatus = $b->booking_status ?? 'reserved';

                        $paymentBadge = match ($paymentStatus) {
                            'paid' => 'bg-success',
                            'failed' => 'bg-danger',
                            'refunded' => 'bg-secondary',
                            default => 'bg-warning',
                        };

                        $bookingBadge = match ($bookingStatus) {
                            'checked_in' => 'bg-primary',
                            'cancelled' => 'bg-danger',
                            'checked_out' => 'bg-secondary',
                            default => 'bg-info',
                        };
                    @endphp

                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $b->booking_no }}</div>
                            <small class="text-muted">#{{ $b->id }}</small>
                        </td>

                        <td>
                            <div class="fw-semibold">{{ $b->customer->name ?? '-' }}</div>
                            <small class="text-muted">{{ $b->customer->email ?? '' }}</small>
                        </td>

                        <td>{{ $b->customer->phone ?? '-' }}</td>

                        <td class="text-center">
                            <span class="badge bg-dark">{{ $b->room->room_no ?? '-' }}</span>
                        </td>

                        <td>{{ $b->room->room_type ?? '-' }}</td>

                        <td>{{ $b->check_in }}</td>
                        <td>{{ $b->check_out }}</td>

                        <td class="text-center">{{ $b->nights }}</td>
                        <td class="text-center">{{ $b->guests }}</td>

                        <td>
                            <div class="d-flex flex-column gap-1">
                                <span class="badge {{ $paymentBadge }}">
                                    {{ strtoupper($paymentStatus) }}
                                </span>
                                <small class="text-muted">
                                    ยอด: {{ $pay ? number_format($pay->amount, 2) : '-' }}
                                </small>
                            </div>
                        </td>

                        <td class="text-center">
                            <span class="badge {{ $bookingBadge }}">
                                {{ strtoupper($bookingStatus) }}
                            </span>
                        </td>

                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                <a class="btn btn-info btn-sm" href="{{ route('bookings.show', $b) }}">
                                    รายละเอียด
                                </a>

                                <a class="btn btn-warning btn-sm" href="{{ route('bookings.edit', $b) }}">
                                    แก้ไข
                                </a>

                                <form method="POST" action="{{ route('bookings.destroy', $b) }}"
                                      onsubmit="return confirm('ยืนยันลบรายการจองนี้?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">
                                        ลบ
                                    </button>
                                </form>

                                {{-- ทางลัดไปเพิ่ม payment ถ้ายังไม่เคยชำระ --}}
                                @if(!$pay)
                                    <a class="btn btn-outline-primary btn-sm"
                                       href="{{ route('payments.create', ['booking_id' => $b->id]) }}">
                                        เพิ่มการชำระ
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12" class="text-center text-muted py-4">
                            ยังไม่มีข้อมูลการจอง
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection