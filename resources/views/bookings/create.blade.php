@extends('layouts.app')

@section('title','Create Booking')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">เพิ่มการจองห้องพัก</h3>
        <small class="text-muted">กรอกข้อมูลการจอง</small>
    </div>

    <a href="{{ route('bookings.index') }}" class="btn btn-secondary">
        กลับ
    </a>
</div>

{{-- Error Message --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('bookings.store') }}">
@csrf

<div class="card shadow-sm mb-4">
    <div class="card-header">
        <strong>ข้อมูลการจอง</strong>
    </div>

    <div class="card-body">

        {{-- Customer --}}
        <div class="mb-3">
            <label class="form-label">ลูกค้า</label>
            <select name="customer_id" class="form-select" required>
                <option value="">-- เลือกลูกค้า --</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                        {{ $c->name }} ({{ $c->phone }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Room --}}
        <div class="mb-3">
            <label class="form-label">ห้องพัก</label>
            <select name="room_id" class="form-select" required>
                <option value="">-- เลือกห้อง --</option>
                @foreach($rooms as $r)
                    <option value="{{ $r->id }}" {{ old('room_id') == $r->id ? 'selected' : '' }}>
                        ห้อง {{ $r->room_no }} | {{ $r->room_type }} | {{ number_format($r->price,2) }} บาท
                    </option>
                @endforeach
            </select>
        </div>

        <div class="row">
            {{-- Check in --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">วันที่เข้า</label>
                <input type="date" name="check_in" class="form-control"
                       value="{{ old('check_in') }}" required>
            </div>

            {{-- Check out --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">วันที่ออก</label>
                <input type="date" name="check_out" class="form-control"
                       value="{{ old('check_out') }}" required>
            </div>

            {{-- Nights --}}
            <div class="col-md-2 mb-3">
                <label class="form-label">จำนวนคืน</label>
                <input type="number" name="nights" class="form-control"
                       value="{{ old('nights',1) }}" min="1" required>
            </div>

            {{-- Guests --}}
            <div class="col-md-2 mb-3">
                <label class="form-label">จำนวนคน</label>
                <input type="number" name="guests" class="form-control"
                       value="{{ old('guests',1) }}" min="1" required>
            </div>
        </div>

        {{-- Booking Status --}}
        <div class="mb-3">
            <label class="form-label">สถานะการจอง</label>
            <select name="booking_status" class="form-select" required>
                <option value="reserved" {{ old('booking_status') == 'reserved' ? 'selected' : '' }}>
                    Reserved
                </option>
                <option value="checked_in" {{ old('booking_status') == 'checked_in' ? 'selected' : '' }}>
                    Checked In
                </option>
                <option value="checked_out" {{ old('booking_status') == 'checked_out' ? 'selected' : '' }}>
                    Checked Out
                </option>
                <option value="cancelled" {{ old('booking_status') == 'cancelled' ? 'selected' : '' }}>
                    Cancelled
                </option>
            </select>
        </div>

    </div>
</div>

{{-- Action --}}
<div class="text-end">
    <button type="submit" class="btn btn-primary">
        บันทึกการจอง
    </button>
</div>

</form>

@endsection