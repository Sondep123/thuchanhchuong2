@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Đăng ký Môn học</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('enrollments.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Chọn Sinh viên</label>
                    <select name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                        <option value="">-- Chọn sinh viên --</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}">{{ $student->name }} - {{ $student->major }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Chọn Môn học</label>
                    <select name="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                        <option value="">-- Chọn môn học --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }} ({{ $course->credits }} tín chỉ)</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Đăng ký môn học</button>
                <a href="{{ route('enrollments.index') }}" class="btn btn-secondary">Quay lại</a>
            </form>
        </div>
    </div>
@endsection