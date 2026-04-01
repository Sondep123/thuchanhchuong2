@extends('layouts.app')
@section('content')
    <h1 class="mb-4">Thêm Sinh viên mới</h1>
    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('students.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Tên sinh viên</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Ngành học</label>
                    <input type="text" name="major" class="form-control @error('major') is-invalid @enderror" 
                           value="{{ old('major') }}" required>
                    @error('major')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email') }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary me-2">Lưu sinh viên</button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Quay lại danh sách</a>
            </form>
        </div>
    </div>
@endsection