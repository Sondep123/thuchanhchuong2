<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::orderBy('appointment_date')
                                    ->orderBy('appointment_time')
                                    ->paginate(10);

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        return view('appointments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'notes'            => 'nullable|string|max:500',
        ]);

        // Kiểm tra không đặt lịch quá khứ (thêm một lần nữa)
        $appointmentDatetime = Carbon::parse($request->appointment_date . ' ' . $request->appointment_time);
        if ($appointmentDatetime->isPast()) {
            return back()->with('error', 'Không thể đặt lịch trong quá khứ!');
        }

        // Kiểm tra trùng lịch (cùng ngày + cùng giờ)
        $exists = Appointment::where('appointment_date', $request->appointment_date)
                             ->where('appointment_time', $request->appointment_time)
                             ->exists();

        if ($exists) {
            return back()->with('error', 'Lịch này đã có người đặt rồi! Vui lòng chọn giờ khác.');
        }

        Appointment::create($request->all());

        return redirect()->route('appointments.index')
                         ->with('success', 'Đặt lịch thành công!');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('appointments.index')
                         ->with('success', 'Đã hủy lịch thành công!');
    }
}