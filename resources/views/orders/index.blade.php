@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Danh sách Đơn hàng</h1>
    <a href="{{ route('orders.create') }}" class="btn btn-success mb-3">+ Tạo đơn hàng mới</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Khách hàng</th>
                <th>Trạng thái</th>
                <th>Tổng tiền</th>
                <th>Ngày tạo</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>
                        <span class="badge 
                            @if($order->status == 'pending') bg-warning 
                            @elseif($order->status == 'processing') bg-info 
                            @else bg-success @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="text-end">{{ number_format($order->total_amount) }} đ</td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-primary">Xem chi tiết</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Chưa có đơn hàng nào</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $orders->links() }}
@endsection