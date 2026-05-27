<?php

namespace App\Http\Controllers\Api\Employee;

use App\Http\Controllers\Controller;
use App\Http\Trait\ResponseApiTrait;
use App\Models\Employee;

class EmployeeController extends Controller
{
    use ResponseApiTrait;
    public function index()
    {
        $employees = Employee::all();

        return $this->responseDesign($employees,200,'success');
    }
}
