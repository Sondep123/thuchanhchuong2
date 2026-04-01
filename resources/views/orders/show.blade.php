@extends('layouts.app')

@section('content')
    <h1>Chi tiết Đơn hàng #{{ $order->id }}</h1>
    <p><strong>Khách hàng:</strong> {{ $order->customer_name }}</p>
    <p><strong>Trạng thái:</strong> 
        <span class="badge @if($order->status=='pending')bg-warning @elseif($order->status=='processing')bg-info @else bg-success @endif">
            {{ ucfirst($order->status) }}
        </span>
    </p>
    <p><strong>Tổng tiền:</strong> {{ number_format($order->total_amount) }} đ</p>

    <h5>Sản phẩm trong đơn</h5>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ number_format($item->price) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->quantity * $item->price) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Cập nhật trạng thái -->
    <form action="{{ route('orders.updateStatus', $order) }}" method="POST" class="mt-4">
        @csrf
        @method('PATCH')
        <select name="status" class="form-select w-50 d-inline">
            <option value="pending" @if($order->status=='pending') selected @endif>Pending</option>
            <option value="processing" @if($order->status=='processing') selected @endif>Processing</option>
            <option value="completed" @if($order->status=='completed') selected @endif>Completed</option>
        </select>
        <button type="submit" class="btn btn-primary">Cập nhật trạng thái</button>
    </form>

    <a href="{{ route('orders.index') }}" class="btn btn-secondary mt-3">Quay lại danh sách</a>
@endsection