<?php

namespace App\Http\Controllers\dashboard\Employee;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePayrollRequest;
use App\Services\dashboard\Employee\PayrollService;
use Illuminate\Http\Request;


class PayrollController extends Controller
{

    protected $payroll;

    public function __construct(PayrollService $payroll)
    {
        $this->payroll = $payroll;
    }

    public function index(Request $request)
    {
        $payrolls = $this->payroll->index($request);
        return view('dashboard.Employees.payrolls.index', compact('payrolls'));
    }

    public function create()
    {
        $employees = $this->payroll->create();
        return view('dashboard.Employees.payrolls.create', compact('employees'));
    }

    public function store(StorePayrollRequest $request)
    {
        return $this->payroll->store($request);
    }

    public function update($id)
    {
        $this->payroll->update($id);
        toastr()->success(trans('messages.update'));
        return redirect()->route('payrolls.index');

    }

    public function show($id)
    {
        $payroll = $this->payroll->show($id);
        return view('dashboard.Employees.payrolls.show', compact('payroll'));
    }

    public function getBasicSalary($employee_id)
    {
        return $this->payroll->getBasicSalary($employee_id);
    }
}
