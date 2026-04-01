@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Danh sách Đặt lịch</h1>
        <a href="{{ route('appointments.create') }}" class="btn btn-success">+ Đặt lịch mới</a>
    </div>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Tên khách</th>
                <th>Ngày đặt</th>
                <th>Giờ đặt</th>
                <th>Ghi chú</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointments as $app)
                <tr>
                    <td>{{ $app->id }}</td>
                    <td>{{ $app->customer_name }}</td>
                    <td>{{ \Carbon\Carbon::parse($app->appointment_date)->format('d/m/Y') }}</td>
                    <td>{{ $app->appointment_time }}</td>
                    <td>{{ $app->notes ?? '-' }}</td>
                    <td>
                        @php
                            $datetime = \Carbon\Carbon::parse($app->appointment_date . ' ' . $app->appointment_time);
                        @endphp
                        @if($datetime->isPast())
                            <span class="badge bg-secondary">Đã qua</span>
                        @else
                            <span class="badge bg-success">Sắp tới</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('appointments.destroy', $app) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Bạn chắc chắn muốn hủy lịch này?')">
                                Hủy lịch
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Chưa có lịch đặt nào</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $appointments->links() }}
@endsection