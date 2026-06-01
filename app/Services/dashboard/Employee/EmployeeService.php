<?php

namespace App\Services\dashboard\Employee;


use App\Models\Employee;
use App\Models\Gender;
use App\Models\JobGrade;
use App\Models\Nationality;
use App\Models\Section;
use App\Models\Specialization;
use App\Models\Workplace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmployeeService
{

    public function getAll($request)
    {
        $key = 'employees_page_' . $request->get('page', 1);

        return Cache::remember($key, now()->addMinutes(5), fn() => Employee::latest()->paginate(10));
    }

    public function create()
    {
        $data['nationalities'] = Nationality::all();
        $data['genders'] = Gender::all();
        $data['Workplaces'] = Workplace::all();
        $data['job_grades'] = JobGrade::all();
        $data['sections'] = Section::all();
        return view('dashboard.Employees.create',$data);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $Employee = Employee::create([
                'name' => ['ar' => $request->Name_ar, 'en' => $request->Name_en],
                'email' => $request->Email,
                'phone' => $request->phone,
                'password'=> Hash::make($request->password),
                'emergency_phone'=>$request->emergency_phone,
                'address'=>$request->address,
                'appointment_date'=>$request->appointment_date,
                'national_number'=>$request->national_number,
                'age'=>$request->age,
                'date_of_birth'=>$request->date_of_birth,
                'nationality_id'=>$request->Nationality,
                'specialization_id'=>$request->specialization_id,
                'section_id'=>$request->section_id,
                'gender_id'=>$request->gender_id,
                'job_grade_id'=>$request->job_grade_id,
                'workplace_id'=>$request->workplace_id,
                'basic_salary'=>$request->basic_salary,
            ]);

            if($request->hasFile('attachments')){

                foreach ($request->file('attachments') as $type => $file) {
                    $originalName = $file->getClientOriginalName();

                    $fileName = $type . '_' . time() . '_' . $originalName;

                    if (is_string($Employee->name) && is_array(json_decode($Employee->name, true))) {
                        $nameArray = json_decode($Employee->name, true);
                        $enName = $nameArray['en'] ?? null;
                    }
                    elseif (is_array($Employee->name)) {
                        $enName = $Employee->name['en'] ?? null;
                    }
                    else {
                        $enName = $Employee->name;
                    }

                    $cleanName = Str::slug($enName, '_');

                    if (empty($cleanName)) {
                        $cleanName = 'emp_' . $Employee->id;
                    }

                    $path = $file->storeAs('employee_' . $cleanName, $fileName, 'employees');

                    $Employee->attachments()->create([
                       'file_path'=>$path,
                        'file_type'=>$type,
                    ]);
                }
            }

            DB::commit();

            return $Employee;
        }
        catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }


    public function show($id)
    {
        $Employee = Employee::findorFail($id)->first();
        return view('dashboard.Employees.show_employee',compact('Employee'));
    }

    public function edit($id)
    {
        $data['nationalities'] = Nationality::all();
        $data['genders'] = Gender::all();
        $data['Workplaces'] = Workplace::all();
        $data['job_grades'] = JobGrade::all();
        $data['sections'] = Section::all();

        $employee = Employee::with(['sections','specializations','workplaces'])->findOrFail($id);
        return view('dashboard.Employees.edit',compact('employee'),$data);
    }

    public function update($request)
    {
        DB::beginTransaction();
        try {
            $employee = Employee::findOrFail($request->id);

            $employee->update([
                'name' => ['ar' => $request->Name_ar, 'en' => $request->Name_en],
                'email' => $request->Email,
                'phone' => $request->phone,
                'password'=> Hash::make($request->password),
                'emergency_phone'=>$request->emergency_phone,
                'address'=>$request->address,
                'appointment_date'=>$request->appointment_date,
                'national_number'=>$request->national_number,
                'age'=>$request->age,
                'date_of_birth'=>$request->date_of_birth,
                'nationality_id'=>$request->Nationality,
                'specialization_id'=>$request->specialization_id,
                'section_id'=>$request->section_id,
                'gender_id'=>$request->gender_id,
                'job_grade_id'=>$request->job_grade_id,
                'workplace_id'=>$request->workplace_id,
                'basic_salary'=>$request->basic_salary,
                'status'=>$request->status,
            ]);

            if ($request->hasFile('attachments')) {

                if (is_string($employee->name) && is_array(json_decode($employee->name, true))) {
                    $nameArray = json_decode($employee->name, true);
                    $enName = $nameArray['en'] ?? null;
                } elseif (is_array($employee->name)) {
                    $enName = $employee->name['en'] ?? null;
                } else {
                    $enName = $employee->name;
                }

                $cleanName = Str::slug($enName, '_');
                if (empty($cleanName)) {
                    $cleanName = 'emp_' . $employee->id;
                }

                $folderName = 'employee_' . $cleanName;


                foreach ($request->file('attachments') as $type => $file) {

                    if ($file && $file->isValid()) {

                        $attachment = $employee->attachments()->where('file_type', $type)->first();

                        $fileName = $type . '_' . time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
                        $filePath = $folderName . '/' . $fileName;

                        if ($attachment) {
                            if (Storage::disk('employees')->exists($attachment->file_path)) {
                                Storage::disk('employees')->delete($attachment->file_path);
                            }

                            $file->storeAs($folderName, $fileName, 'employees');

                            $attachment->update([
                                'file_path' => $filePath,
                            ]);
                        } else {
                            $file->storeAs($folderName, $fileName, 'employees');

                            $employee->attachments()->create([
                                'file_path' => $filePath,
                                'file_type' => $type,
                            ]);
                        }
                    }
                }
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function destroy($request)
    {

    }


    public function getSpecializations($section_id)
    {
        $specializations = Specialization::where('section_id', $section_id)->get();

        $formattedData = $specializations->map(function ($item) {
            return [
                'id'   => $item->id,
                'name' => $item->getTranslation('name', app()->getLocale()),

            ];
        });

        return response()->json($formattedData);
    }
}
