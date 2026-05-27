<x-app-layout>
    @section('title')
        {{trans('main_trans.title')}}
    @stop



    <div class="col-xl">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{trans('employee.Add_Employee')}}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('Employees.update','test') }}" method="post" enctype="multipart/form-data" >
                    @csrf
                    @method('PUT')
                    {{--Name--}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="name_ar">{{trans('employee.Name_ar')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-user"></i></span>
                                <input name="Name_ar" type="text" class="form-control" id="name_ar" placeholder="Enter Name Arabic" aria-label="Name Arabic" value="{{old('Name_ar',$employee->getTranslation('name', 'ar'))}}" />
                                <input type="hidden" name="id" value="{{$employee->id}}">
                            </div>
                            @error('Name_ar')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="name_en">{{trans('employee.Name_en')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-user"></i></span>
                                <input name="Name_en" type="text" class="form-control" id="name_en" placeholder="Enter Name English" aria-label="Name English" value="{{ old('Name_en', $employee->getTranslation('name', 'en')) }}" />
                            </div>
                            @error('Name_en')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>


                    <div class="row">
                        {{-- Email --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="basic-icon-default-email">{{trans('employee.email')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-envelope"></i></span>
                                <input name="Email" type="email" id="basic-icon-default-email" class="form-control" placeholder="Enter Email" aria-label="Email" value="{{old('Email',$employee->email)}}" />
                                <span class="input-group-text">@example.com</span>
                            </div>
                            @error('Email')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="basic-icon-default-password">{{trans('employee.password')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-lock-alt"></i></span>
                                <input name="password" type="password" id="basic-icon-default-password" class="form-control" placeholder="Enter Password" aria-label="password" value="{{old('password',$employee->password)}}" />
                            </div>
                            @error('password')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>


                    <div class="row">
                        {{-- Phone --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="phone">{{trans('employee.phone')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-phone"></i></span>
                                <input name="phone" type="text" id="phone" class="form-control phone-mask" placeholder="658 799 8941" value="{{old('phone',$employee->phone)}}" />
                            </div>
                            @error('phone')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Phone Emergency --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="emergency_phone">{{trans('employee.emergency_phone')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bxs-phone-call"></i></span>
                                <input name="emergency_phone" type="text" id="emergency_phone" class="form-control phone-mask" placeholder="658 799 8941"  value="{{old('emergency_phone',$employee->emergency_phone)}}" />
                            </div>
                            @error('emergency_phone')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>


                    <div class="row">
                        {{-- Date of Birth --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="date_of_birth">{{trans('employee.date_of_birth')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-calendar"></i></span>
                                <input name="date_of_birth" type="date" id="date_of_birth" class="form-control" value="{{old('date_of_birth',$employee->date_of_birth)}}" />
                            </div>
                            @error('date_of_birth')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Age --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="age">{{trans('employee.age')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-cake" ></i></span>
                                <input name="age" type="number" id="age" class="form-control" value="{{old('age',$employee->age)}}" readonly/>
                            </div>
                            @error('age')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>






                    <div class="row">
                        {{-- Nationality --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="Nationality">{{trans('employee.Nationality')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-globe"></i></span>

                                <select name="Nationality" id="Nationality" class="form-select">
                                    {{-- في التعديل بنشيل الـ selected من هنا عشان السيستم يروح يختار الجنسية المسجلة فوراً --}}
                                    <option disabled>{{ trans('employee.select_nationality') }}</option>

                                    @foreach($nationalities as $nationalitie)
                                        <option value="{{ $nationalitie->id }}"
                                            {{ old('Nationality', $employee->Nationality) == $nationalitie->id ? 'selected' : '' }}>
                                            {{ $nationalitie->name }}
                                        </option>
                                    @endforeach
                                </select>


                            </div>
                            @error('Nationality')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- National ID --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="national_number">{{trans('employee.national_number')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-id-card"></i></span>
                                <input name="national_number" type="text" id="national_number" class="form-control" placeholder="Enter National ID" value="{{old('national_number',$employee->national_number)}}" />
                            </div>
                            @error('national_number')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>






                    <div class="row">
                        {{-- Section --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="section_id">{{trans('employee.section_id')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-layer"></i></span>
                                <select name="section_id" id="section_id" class="form-select">
                                    <option disabled>{{ trans('employee.select_section') }}</option>
                                    @foreach($sections as $section)
                                        <option value="{{ $section->id }}"
                                            {{ old('section_id', $employee->section_id) == $section->id ? 'selected' : '' }}>
                                            {{ $section->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('section_id')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>


                        {{-- Specialization --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="specialization_id">{{trans('employee.specialization_id')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-briefcase"></i></span>
                                <select name="specialization_id" id="specialization_id" class="form-select">
                                    <option selected disabled>{{trans('employee.select_Specialization')}}</option>


                                </select>
                                <input type="hidden" id="old_specialization" value="{{ old('specialization_id',$employee->specialization_id)}}">
                            </div>
                            @error('specialization_id')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>




                    <div class="row">
                        {{-- Gender --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="gender_id">{{trans('employee.gender_id')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-male-female"></i></span>
                                <select name="gender_id" id="gender_id" class="form-select">
                                    <option disabled>{{ trans('employee.select_gender') }}</option>
                                    @foreach($genders as $gender)
                                        <option value="{{ $gender->id }}"
                                            {{ old('gender_id', $employee->gender_id) == $gender->id ? 'selected' : '' }}>
                                            {{ $gender->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('gender_id')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Job Grade --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="job_grade_id">{{trans('employee.job_grade_id')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-trending-up"></i></span>
                                <select name="job_grade_id" id="job_grade_id" class="form-select">
                                    <option disabled>{{ trans('employee.select_job_grade') }}</option>
                                    @foreach($job_grades as $grade)
                                        <option value="{{ $grade->id }}"
                                            {{ old('job_grade_id', $employee->job_grade_id) == $grade->id ? 'selected' : '' }}>
                                            {{ $grade->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('job_grade_id')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>




                    <div class="row">
                        {{-- Appointment Date --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="appointment_date">{{trans('employee.appointment_date')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-calendar-event"></i></span>
                                <input name="appointment_date" type="date" id="appointment_date" class="form-control" value="{{ old('appointment_date', $employee->appointment_date) }}" />
                            </div>
                            @error('appointment_date')
                            <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>


                        {{-- Workplace --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="workplace_id">{{trans('employee.workplace_id')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-buildings"></i></span>
                                <select name="workplace_id" id="workplace_id" class="form-select">
                                    <option disabled>{{ trans('employee.select_workplace') }}</option>

                                    @foreach($Workplaces as $workplace)
                                        <option value="{{ $workplace->id }}"
                                            {{ old('workplace_id', $employee->workplace_id) == $workplace->id ? 'selected' : '' }}>
                                            {{ $workplace->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('workplace_id')
                            <div class="alert alert-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>


                    <div class="row">
                        {{-- 1. المرتب الأساسي --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="basic_salary">{{ trans('employee.basic_salary') }}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-money"></i></span>
                                <input name="basic_salary" type="number" step="0.01" min="0" class="form-control" id="basic_salary" placeholder="0.00" value="{{ old('basic_salary', $employee->basic_salary) }}"/>
                                <span class="input-group-text">EGP</span>
                            </div>
                            @error('basic_salary')
                            <div class="alert alert-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="status">{{ trans('employee.Employee_status') }}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-toggle-left"></i></span>
                                <select name="status" id="status" class="form-select">
                                    {{-- الخيار 1: مفعل --}}
                                    <option value="1" {{ old('status', $employee->status) == 1 ? 'selected' : '' }}>
                                        {{ trans('employee.active') }}
                                    </option>
                                    {{-- الخيار 0: غير مفعل --}}
                                    <option value="0" {{ old('status', $employee->status) == 0 ? 'selected' : '' }}>
                                        {{ trans('employee.unactive') }}
                                    </option>
                                </select>
                            </div>
                            @error('status')
                            <div class="alert alert-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>




                    {{-- Address --}}
                    <div class="mb-3">
                        <label class="form-label" for="address">{{trans('employee.address')}}</label>
                        <div class="input-group input-group-merge">
                            <span class="input-group-text"><i class="bx bx-map"></i></span>
                            <textarea  name="address" id="address" class="form-control" placeholder="Enter full address (City, Street, Building...)" rows="3" >{{ old('address', $employee->address) }}</textarea>
                        </div>
                        @error('address')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <hr class="my-2">



                    <div class="row mt-4">
                        <div class="col-12">


                            <h5 class="mb-0">
                                <i class="bx bx-paperclip me-1"></i> {{trans('employee.attachments')}}
                            </h5>
                            <hr class="my-2">
                        </div>
                    </div>

                    <div class="row">
                        {{-- صورة شخصية --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="photo">{{trans('employee.photo')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-image-add"></i></span>
                                <input name="attachments[photo]" type="file" id="photo" class="form-control" accept="image/*" />
                            </div>
                            @error('attachments.photo')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- عقد العمل --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="contract">{{trans('employee.contract')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-file"></i></span>
                                <input name="attachments[contract]" type="file" id="contract" class="form-control"  />
                            </div>
                            @error('attachments.contract')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- صورة البطاقة --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="id_card_image">{{trans('employee.id_card_image')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-id-card"></i></span>
                                <input name="attachments[id_card_image]" type="file" id="id_card_image" class="form-control" />
                            </div>
                            @error('attachments.id_card_image')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        {{-- شهادة التخرج --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="graduation_certificate">{{trans('employee.graduation_certificate')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-graduation-cap"></i></span>
                                <input name="attachments[graduation_certificate]" type="file" id="graduation_certificate" class="form-control"  />
                            </div>
                            @error('attachments.graduation_certificate')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- الفيش الجنائي --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="criminal_record">{{trans('employee.criminal_record')}}</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-check-shield"></i></span>
                                <input name="attachments[criminal_record]" type="file" id="criminal_record" class="form-control" />
                            </div>
                            @error('attachments.criminal_record')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">{{trans('employee.send')}}</button>
                </form>
            </div>
        </div>
    </div>

</x-app-layout>






