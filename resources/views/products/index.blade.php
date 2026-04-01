@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Quản lý Sản phẩm - Kho hàng</h1>
        <a href="{{ route('products.create') }}" class="btn btn-success">+ Thêm sản phẩm mới</a>
    </div>
    <!-- Tìm kiếm -->
    <form method="GET" class="mb-4">
        <div class="input-group w-50">
            <input type="text" name="search" class="form-control" 
                   placeholder="Tìm kiếm theo tên sản phẩm..." 
                   value="{{ request('search') }}">
            <button class="btn btn-primary" type="submit">Tìm</button>
            @if(request('search'))
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Xóa</a>
            @endif
        </div>
    </form>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Tên sản phẩm</th>
                <th>Giá (VND)</th>
                <th>Tồn kho</th>
                <th>Trạng thái</th>
                <th>Danh mục</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td class="text-end">{{ number_format($product->price) }}</td>
                    <td class="text-center">{{ $product->quantity }}</td>
                    <td>
                        @if($product->quantity == 0)
                            <span class="badge bg-danger">Hết hàng</span>
                        @elseif($product->quantity < 5)
                            <span class="badge bg-warning text-dark">Sắp hết hàng</span>
                        @else
                            <span class="badge bg-success">Còn hàng</span>
                        @endif
                    </td>
                    <td>{{ $product->category }}</td>
                    <td>
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-primary">Sửa</a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                Xóa
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Chưa có sản phẩm nào</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="d-flex justify-content-center">
        {{ $products->links() }}
    </div>
@endsection