<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Site;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(): View
    {
        $employees = Employee::with('site')->orderBy('employee_code')->get();

        return view('attendance.index', compact('employees'));
    }

    public function checkIn(Request $request): RedirectResponse
    {
        $employee = $this->validatedEmployee($request);

        $now   = now();
        $today = $now->toDateString();

        if (Attendance::where('employee_id', $employee->id)->where('date', $today)->exists()) {
            return $this->respond($request, 'error', "{$employee->full_name} sudah absen masuk hari ini.");
        }

        try {
            Attendance::create([
                'employee_id' => $employee->id,
                'date'        => $today,
                'check_in_at' => $now,
            ]);
        } catch (UniqueConstraintViolationException) {
            return $this->respond($request, 'error', "{$employee->full_name} sudah absen masuk hari ini.");
        }

        return $this->respond($request, 'success', "Absen masuk {$employee->full_name} tercatat pukul {$now->format('H:i')}.");
    }

    public function checkOut(Request $request): RedirectResponse
    {
        $employee = $this->validatedEmployee($request);

        $now = now();

        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('date', $now->toDateString())
            ->first();

        if (! $attendance) {
            return $this->respond($request, 'error', "{$employee->full_name} belum absen masuk hari ini.");
        }

        if ($attendance->check_out_at) {
            return $this->respond($request, 'error', "{$employee->full_name} sudah absen pulang hari ini.");
        }

        $updated = Attendance::where('id', $attendance->id)
            ->whereNull('check_out_at')
            ->update(['check_out_at' => $now]);

        if (! $updated) {
            return $this->respond($request, 'error', "{$employee->full_name} sudah absen pulang hari ini.");
        }

        return $this->respond($request, 'success', "Absen pulang {$employee->full_name} tercatat pukul {$now->format('H:i')}.");
    }

    public function history(Request $request): View
    {
        $request->validate([
            'date'    => ['nullable', 'date'],
            'site_id' => ['nullable', 'exists:sites,id'],
        ]);

        $attendances = Attendance::with('employee.site')
            ->when($request->filled('date'), fn ($q) => $q->where('date', $request->date))
            ->when($request->filled('site_id'), fn ($q) => $q->whereHas(
                'employee', fn ($e) => $e->where('site_id', $request->site_id)
            ))
            ->orderByDesc('date')
            ->orderByDesc('check_in_at')
            ->paginate(15)
            ->withQueryString();

        $sites = Site::orderBy('name')->get();

        return view('attendance.history', compact('attendances', 'sites'));
    }

    private function validatedEmployee(Request $request): Employee
    {
        $data = $request->validate(
            ['employee_id' => ['required', 'exists:employees,id']],
            [
                'employee_id.required' => 'Pilih karyawan terlebih dahulu.',
                'employee_id.exists'   => 'Karyawan tidak ditemukan.',
            ]
        );

        return Employee::findOrFail($data['employee_id']);
    }

    private function respond(Request $request, string $type, string $message): RedirectResponse
    {
        return back()->withInput($request->only('employee_id'))->with($type, $message);
    }
}