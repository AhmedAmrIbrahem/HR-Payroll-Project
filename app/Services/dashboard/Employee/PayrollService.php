<?php
namespace App\Services\dashboard\Employee;


use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PayrollService
{
    public function index($request)
    {
        $query = Payroll::with('employee');

        if ($request->filled('employee_name')) {
            $name = $request->input('employee_name');
            $query->whereHas('employee', function($q) use ($name) {
                $q->where('name', 'LIKE', '%' . $name . '%');
            });
        }

        if ($request->filled('month')) {
            $query->where('month', $request->input('month'));
        }

        if ($request->filled('year')) {
            $query->where('year', $request->input('year'));
        }

        $key = 'payrolls_' . $request->input('month') . '_' . $request->input('year') . '_' . $request->input('employee_name') . '_page_' . $request->input('page', 1);

        $payrolls = Cache::remember($key, now()->addMinutes(10), function() use ($query) {
            return $query->paginate(10);
        });

        return $payrolls;
    }

    public function create()
    {
        return Employee::where('status', 1)->get();
    }

    public function store($request)
    {

        $employee = Employee::findOrFail($request->employee_id);
        $basicSalary = $employee->basic_salary;

        $overtimeHours = $request->input('overtime_hours', 0) ?? 0;
        $doubleDays = $request->input('double_days', 0) ?? 0;
        $allowances = $request->input('allowances', 0) ?? 0;
        $bonuses = $request->input('bonuses', 0) ?? 0;
        $deductions = $request->input('deductions', 0) ?? 0;
        $insurance = $request->input('insurance_deductions', 0) ?? 0;

        $hourlyRate = ($basicSalary / 30) / 8;
        $totalOvertimeAmount = $overtimeHours * ($hourlyRate * 1.5);

        $dailyRate = $basicSalary / 30;
        $totalDoubleDaysAmount = $doubleDays * $dailyRate;

        $netSalary = ($basicSalary + $totalOvertimeAmount + $totalDoubleDaysAmount + $allowances + $bonuses) - ($deductions + $insurance);

        try {
        Payroll::create([
            'employee_id' => $request->employee_id,
            'month' => $request->month,
            'year'  => $request->year,
            'basic_salary' => $basicSalary,
            'overtime_hours' => $overtimeHours,
            'double_days' => $doubleDays,
            'allowances'  => $allowances,
            'bonuses' => $bonuses,
            'deductions' => $deductions,
            'insurance_deductions' => $insurance,
            'net_salary' => $netSalary,
            'notes' => $request->notes,
            'status' => 'pending',
            ]);

            return redirect()->route('payrolls.index')->with('success', app()->getLocale() == 'ar' ? 'تم إنشاء مسير الراتب بنجاح.' : 'Payroll created successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->withInput()->with('error', app()->getLocale() == 'ar' ? 'هذا الموظف لديه سجل راتب بالفعل لهذا الشهر والفرع.' : 'Payroll already exists for this employee in this month.');
        }
    }

    public function show($id)
    {
        return Payroll::with('employee')->findOrFail($id);
    }

    public function update($id)
    {
        Payroll::findOrFail($id)->update([
            'status'  => 'paid',
            'paid_at' => now(),
        ]);
        return true;
    }

    public function getBasicSalary($employee_id)
    {
        $employee = Employee::find($employee_id);
        if ($employee) {
            return response()->json(['basic_salary' => $employee->basic_salary]);
        }
        return response()->json(['basic_salary' => 0]);
    }
}
