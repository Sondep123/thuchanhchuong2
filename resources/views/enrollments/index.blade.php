@extends('layouts.app')
@section('content')
    <h1 class="mb-4">Danh sách Đăng ký Môn học</h1>
    <a href="{{ route('enrollments.create') }}" class="btn btn-success mb-3">+ Đăng ký môn mới</a>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Sinh viên</th>
                <th>Ngành</th>
                <th>Môn học đã đăng ký</th>
                <th>Tổng tín chỉ</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->major }}</td>
                    <td>
                        @if($student->courses->isEmpty())
                            <span class="text-muted">Chưa đăng ký môn nào</span>
                        @else
                            <ul class="list-unstyled mb-0">
                                @foreach($student->courses as $course)
                                    <li>{{ $course->name }} ({{ $course->credits }} tín chỉ)</li>
                                @endforeach
                            </ul>
                        @endif
                    </td>
                    <td><strong>{{ $student->totalCredits() }}</strong> / 18</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">Chưa có dữ liệu</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection