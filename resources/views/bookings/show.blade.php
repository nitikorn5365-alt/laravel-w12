@extends('layouts.app')

@section('title','Booking Detail')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">รายละเอียดการจอง</h3>
        <small class="text-muted">Booking No: {{ $booking->booking_no }}</small>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('bookings.edit', $booking) }}" class="btn btn-warning">
            แก้ไข
        </a>
        <a href="{{ route('bookings.index') }}" class="btn btn-secondary">
            กลับ
        </a>
    </div>
</div>

{{-- ================= Booking Information ================= --}}
<div class="card shadow-sm mb-4">
    <div class="card-header">
        <strong>ข้อมูลการจอง</strong>
    </div>

    <div class="card-body">
        <div class="row mb-2">
            <div class="col-md-4"><strong>วันที่เข้า:</strong> {{ $booking->check_in }}</div>
            <div class="col-md-4"><strong>วันที่ออก:</strong> {{ $booking->check_out }}</div>
            <div class="col-md-4"><strong>จำนวนคืน:</strong> {{ $booking->nights }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-md-4"><strong>จำนวนผู้เข้าพัก:</strong> {{ $booking->guests }}</div>
            <div class="col-md-4">
                <strong>สถานะการจอง:</strong>
                <span class="badge bg-info">
                    {{ strtoupper($booking->booking_status) }}
                </span>
            </div>
            <div class="col-md-4">
                <strong>วันที่สร้าง:</strong> {{ $booking->created_at }}
            </div>
        </div>
    </div>
</div>

{{-- ================= Customer Information ================= --}}
<div class="card shadow-sm mb-4">
    <div class="card-header">
        <strong>ข้อมูลลูกค้า</strong>
    </div>

    <div class="card-body">
        @if($booking->customer)
            <div class="row mb-2">
                <div class="col-md-4"><strong>ชื่อ:</strong> {{ $booking->customer->name }}</div>
                <div class="col-md-4"><strong>เบอร์:</strong> {{ $booking->customer->phone }}</div>
                <div class="col-md-4"><strong>อีเมล:</strong> {{ $booking->customer->email ?? '-' }}</div>
            </div>
        @else
            <div class="text-muted">ไม่พบข้อมูลลูกค้า</div>
        @endif
    </div>
</div>

{{-- ================= Room Information ================= --}}
<div class="card shadow-sm mb-4">
    <div class="card-header">
        <strong>ข้อมูลห้องพัก</strong>
    </div>

    <div class="card-body">
        @if($booking->room)
            <div class="row mb-2">
                <div class="col-md-4"><strong>เลขห้อง:</strong> {{ $booking->room->room_no }}</div>
                <div class="col-md-4"><strong>ประเภท:</strong> {{ $booking->room->room_type }}</div>
                <div class="col-md-4"><strong>ราคา/คืน:</strong> {{ number_format($booking->room->price,2) }}</div>
            </div>

            <div class="row">
                <div class="col-md-4"><strong>ความจุ:</strong> {{ $booking->room->capacity }} คน</div>
                <div class="col-md-4">
                    <strong>สถานะห้อง:</strong>
                    <span class="badge bg-dark">
                        {{ strtoupper($booking->room->status) }}
                    </span>
                </div>
            </div>
        @else
            <div class="text-muted">ไม่พบข้อมูลห้องพัก</div>
        @endif
    </div>
</div>

{{-- ================= Payment Information ================= --}}
<div class="card shadow-sm mb-4">
    <div class="card-header">
        <strong>ข้อมูลการชำระเงิน</strong>
    </div>

    <div class="card-body">
        @if($booking->payment)
            <div class="row mb-2">
                <div class="col-md-4"><strong>วิธีชำระ:</strong> {{ strtoupper($booking->payment->method) }}</div>
                <div class="col-md-4"><strong>จำนวนเงิน:</strong> {{ number_format($booking->payment->amount,2) }}</div>
                <div class="col-md-4">
                    <strong>สถานะ:</strong>
                    <span class="badge bg-success">
                        {{ strtoupper($booking->payment->payment_status) }}
                    </span>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <strong>วันที่ชำระ:</strong>
                    {{ $booking->payment->paid_at ?? '-' }}
                </div>
            </div>
        @else
            <div class="text-muted">
                ยังไม่มีข้อมูลการชำระเงิน
                <div class="mt-2">
                    <a href="{{ route('payments.create', ['booking_id' => $booking->id]) }}"
                       class="btn btn-outline-primary btn-sm">
                        เพิ่มการชำระเงิน
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

@endsection