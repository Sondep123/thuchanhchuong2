@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Tạo Đơn hàng mới</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
                @csrf

                <div class="mb-3">
                    <label>Tên khách hàng</label>
                    <input type="text" name="customer_name" class="form-control" required>
                </div>

                <h5>Chọn sản phẩm</h5>
                <div id="items-container">
                    <div class="row mb-3 item-row">
                        <div class="col-md-6">
                            <select name="products[0][id]" class="form-select" required>
                                <option value="">-- Chọn sản phẩm --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }} - {{ number_format($product->price) }} đ</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="number" name="products[0][quantity]" class="form-control" placeholder="Số lượng" min="1" required>
                        </div>
                        <div class="col-md-3">
                            <button type="button" class="btn btn-danger remove-item">Xóa</button>
                        </div>
                    </div>
                </div>

                <button type="button" id="add-item" class="btn btn-secondary mb-3">+ Thêm sản phẩm</button>
                <br>
                <button type="submit" class="btn btn-primary">Tạo đơn hàng</button>
                <a href="{{ route('orders.index') }}" class="btn btn-secondary">Quay lại</a>
            </form>
        </div>
    </div>

    <script>
        let itemIndex = 1;
        document.getElementById('add-item').addEventListener('click', function() {
            const container = document.getElementById('items-container');
            const newRow = document.createElement('div');
            newRow.className = 'row mb-3 item-row';
            newRow.innerHTML = `
                <div class="col-md-6">
                    <select name="products[${itemIndex}][id]" class="form-select" required>
                        <option value="">-- Chọn sản phẩm --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }} - {{ number_format($product->price) }} đ</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" name="products[${itemIndex}][quantity]" class="form-control" placeholder="Số lượng" min="1" required>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-danger remove-item">Xóa</button>
                </div>
            `;
            container.appendChild(newRow);
            itemIndex++;
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-item')) {
                e.target.closest('.item-row').remove();
            }
        });
    </script>
@endsection