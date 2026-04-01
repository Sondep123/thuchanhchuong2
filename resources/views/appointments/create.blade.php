@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Đặt lịch mới</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('appointments.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Tên khách hàng</label>
                    <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" 
                           value="{{ old('customer_name') }}" required>
                    @error('customer_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Ngày đặt lịch</label>
                    <input type="date" name="appointment_date" class="form-control @error('appointment_date') is-invalid @enderror" 
                           value="{{ old('appointment_date') }}" required>
                    @error('appointment_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Giờ đặt lịch</label>
                    <input type="time" name="appointment_time" class="form-control @error('appointment_time') is-invalid @enderror" 
                           value="{{ old('appointment_time') }}" required>
                    @error('appointment_time')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Ghi chú (tùy chọn)</label>
                    <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Đặt lịch</button>
                <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Quay lại</a>
            </form>
        </div>
    </div>
@endsection