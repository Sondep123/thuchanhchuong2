@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Danh sách Sinh viên</h1>
        <a href="{{ route('students.create') }}" class="btn btn-success">+ Thêm sinh viên</a>
    </div>
    <!-- Tìm kiếm -->
    <form method="GET" class="mb-4">
        <div class="input-group w-50">
            <input type="text" name="search" class="form-control" 
                   placeholder="Tìm kiếm theo tên..." 
                   value="{{ request('search') }}">
            <button class="btn btn-primary" type="submit">Tìm</button>
            @if(request('search'))
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Xóa tìm kiếm</a>
            @endif
        </div>
    </form>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Tên sinh viên</th>
                <th>Ngành học</th>
                <th>Email</th>
                <th>Ngày tạo</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->major }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->created_at->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Chưa có dữ liệu</td></tr>
            @endforelse
        </tbody>
    </table>
    <!-- Phân trang -->
    <div class="d-flex justify-content-center">
        {{ $students->links() }}
    </div>
@endsection