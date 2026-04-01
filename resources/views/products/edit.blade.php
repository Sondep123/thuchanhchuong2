@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Sửa thông tin sản phẩm</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('products.update', $product) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label>Tên sản phẩm</label>
                    <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                </div>
                <div class="mb-3">
                    <label>Giá (VND)</label>
                    <input type="number" name="price" step="0.01" class="form-control" value="{{ $product->price }}" required>
                </div>
                <div class="mb-3">
                    <label>Số lượng tồn kho</label>
                    <input type="number" name="quantity" class="form-control" value="{{ $product->quantity }}" required>
                </div>
                <div class="mb-3">
                    <label>Danh mục</label>
                    <input type="text" name="category" class="form-control" value="{{ $product->category }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Cập nhật</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Quay lại</a>
            </form>
        </div>
    </div>
@endsection