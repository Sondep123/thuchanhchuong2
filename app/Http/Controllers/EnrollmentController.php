<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        $students = Student::with('courses')->get();
        return view('enrollments.index', compact('students'));
    }

    public function create()
    {
        $students = Student::all();
        $courses = Course::all();
        return view('enrollments.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id'  => 'required|exists:courses,id',
        ]);

        $student = Student::findOrFail($request->student_id);
        $course  = Course::findOrFail($request->course_id);

        // Kiểm tra đã đăng ký môn này chưa
        if ($student->courses()->where('course_id', $course->id)->exists()) {
            return back()->with('error', 'Sinh viên đã đăng ký môn học này rồi!');
        }

        // Kiểm tra tổng tín chỉ không vượt 18
        $currentCredits = $student->courses->sum('credits');
        if ($currentCredits + $course->credits > 18) {
            return back()->with('error', 'Vượt quá giới hạn 18 tín chỉ!');
        }

        // Đăng ký môn
        $student->courses()->attach($course->id);

        return redirect()->route('enrollments.index')
                         ->with('success', 'Đăng ký môn học thành công!');
    }
}