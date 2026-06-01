<?php

namespace App\Http\Controllers\dashboard\Employee;

use App\Http\Controllers\Controller;
use App\Http\Requests\EmployeeStoreRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Services\dashboard\Employee\EmployeeService;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{

    protected $employeeService;

    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }
    public function index(Request $request)
    {
        $Employees = $this->employeeService->getAll($request);
        return view('dashboard.Employees.index', compact('Employees'));
    }


    public function create()
    {
       return $this->employeeService->create();
    }


    public function store(EmployeeStoreRequest $request)
    {
        try {

            $this->employeeService->store($request);
            toastr()->success(trans('messages.success'));
            return redirect()->route('Employees.index');

        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }


    public function show($id)
    {
        return $this->employeeService->show($id);
    }


    public function edit($id)
    {
        return $this->employeeService->edit($id);
    }


    public function update(UpdateEmployeeRequest $request)
    {
        try {
            $this->employeeService->update($request);
            return redirect()->route('Employees.index')->with('success', trans('main_trans.update_success'));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }


    public function destroy(Employee $employee)
    {
        //
    }

    public function getSpecializations($section_id)
    {
        return $this->employeeService->getSpecializations($section_id);
    }
}
