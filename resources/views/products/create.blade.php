@extends('layouts.app')
@section('content')
    <h1 class="mb-4">Thêm Sản phẩm mới</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Tên sản phẩm</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label>Giá (VND)</label>
                    <input type="number" name="price" step="0.01" class="form-control @error('price') is-invalid @enderror" 
                           value="{{ old('price') }}" required>
                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label>Số lượng tồn kho</label>
                    <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                           value="{{ old('quantity') }}" required>
                    @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label>Danh mục</label>
                    <input type="text" name="category" class="form-control @error('category') is-invalid @enderror" 
                           value="{{ old('category') }}" required>
                    @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary">Lưu sản phẩm</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Quay lại</a>
            </form>
        </div>
    </div>
@endsection