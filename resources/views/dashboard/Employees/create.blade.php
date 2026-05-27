<x-app-layout>
    @section('title')
        {{trans('main_trans.title')}}
    @stop

    <div class="col-xl">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                <h5 class="mb-0 fw-bold text-dark"><i class="bx bx-user-plus me-1 fs-4"></i> {{trans('employee.Add_Employee')}}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('Employees.store') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    {{-- الاسم --}}
                    <div class="row">
                        <div class="col-md-6 mb-3 text-start">
                            <label class="form-label fw-semibold" for="name_ar">{{trans('employee.Name_ar')}}</label>
                            <input name="Name_ar" type="text" class="form-control px-3" id="name_ar" placeholder="Enter Name Arabic" value="{{old('Name_ar')}}" />
                            @error('Name_ar')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3 text-start">
                            <label class="form-label fw-semibold" for="name_en">{{trans('employee.Name_en')}}</label>
                            <input name="Name_en" type="text" class="form-control px-3" id="name_en" placeholder="Enter Name English" value="{{old('Name_en')}}" />
                            @error('Name_en')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- البريد والرمز --}}
                    <div class="row">
                        <div class="col-md-6 mb-3 text-start">
                            <label class="form-label fw-semibold" for="basic-icon-default-email">{{trans('employee.email')}}</label>
                            <input name="Email" type="email" id="basic-icon-default-email" class="form-control px-3" placeholder="example@company.com" value="{{old('Email')}}" />
                            @error('Email')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3 text-start">
                            <label class="form-label fw-semibold" for="basic-icon-default-password">{{trans('employee.password')}}</label>
                            <input name="password" type="password" id="basic-icon-default-password" class="form-control px-3" placeholder="••••••••" value="{{old('password')}}" />
                            @error('password')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- الهواتف --}}
                    <div class="row">
                        <div class="col-md-6 mb-3 text-start">
                            <label class="form-label fw-semibold" for="phone">{{trans('employee.phone')}}</label>
                            <input name="phone" type="text" id="phone" class="form-control phone-mask px-3" placeholder="658 799 8941" value="{{old('phone')}}" />
                            @error('phone')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3 text-start">
                            <label class="form-label fw-semibold" for="emergency_phone">{{trans('employee.emergency_phone')}}</label>
                            <input name="emergency_phone" type="text" id="emergency_phone" class="form-control phone-mask px-3" placeholder="658 799 8941" value="{{old('emergency_phone')}}" />
                            @error('emergency_phone')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- الميلاد والعمر --}}
                    <div class="row">
                        <div class="col-md-6 mb-3 text-start">
                            <label class="form-label fw-semibold" for="date_of_birth">{{trans('employee.date_of_birth')}}</label>
                            <input name="date_of_birth" type="date" id="date_of_birth" class="form-control px-3" value="{{old('date_of_birth')}}" />
                            @error('date_of_birth')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3 text-start">
                            <label class="form-label fw-semibold" for="age">{{trans('employee.age')}}</label>
                            <input name="age" type="number" id="age" class="form-control px-3 bg-light text-muted" value="{{old('age')}}" readonly/>
                            @error('age')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- الجنسية والرقم القومي --}}
                    <div class="row">
                        <div class="col-md-6 mb-3 text-start">
                            <label class="form-label fw-semibold" for="Nationality">{{trans('employee.Nationality')}}</label>
                            <select name="Nationality" id="Nationality" class="form-select px-3">
                                <option disabled {{ old('Nationality') ? '' : 'selected' }}>{{ trans('employee.select_nationality') }}</option>
                                @foreach($nationalities as $nationalitie)
                                    <option value="{{ $nationalitie->id }}" {{ old('Nationality') == $nationalitie->id ? 'selected' : '' }}>{{ $nationalitie->name }}</option>
                                @endforeach
                            </select>
                            @error('Nationality')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3 text-start">
                            <label class="form-label fw-semibold" for="national_number">{{trans('employee.national_number')}}</label>
                            <input name="national_number" type="text" id="national_number" class="form-control px-3" placeholder="Enter National ID" value="{{old('national_number')}}" />
                            @error('national_number')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- القسم والتخصص --}}
                    <div class="row">
                        <div class="col-md-6 mb-3 text-start">
                            <label class="form-label fw-semibold" for="section_id">{{trans('employee.section_id')}}</label>
                            <select name="section_id" id="section_id" class="form-select px-3">
                                <option disabled {{ old('section_id') ? '' : 'selected' }}>{{ trans('employee.select_section') }}</option>
                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}" {{ old('section_id') == $section->id ? 'selected' : '' }}>{{ $section->name }}</option>
                                @endforeach
                            </select>
                            @error('section_id')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3 text-start">
                            <label class="form-label fw-semibold" for="specialization_id">{{trans('employee.specialization_id')}}</label>
                            <select name="specialization_id" id="specialization_id" class="form-select px-3">
                                <option selected disabled>{{trans('employee.select_Specialization')}}</option>
                            </select>
                            <input type="hidden" id="old_specialization" value="{{ old('specialization_id') }}">
                            @error('specialization_id')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- النوع والدرجة الوظيفية --}}
                    <div class="row">
                        <div class="col-md-6 mb-3 text-start">
                            <label class="form-label fw-semibold" for="gender_id">{{trans('employee.gender_id')}}</label>
                            <select name="gender_id" id="gender_id" class="form-select px-3">
                                <option disabled {{ old('gender_id') ? '' : 'selected' }}>{{ trans('employee.select_gender') }}</option>
                                @foreach($genders as $gender)
                                    <option value="{{ $gender->id }}" {{ old('gender_id') == $gender->id ? 'selected' : '' }}>{{ $gender->name }}</option>
                                @endforeach
                            </select>
                            @error('gender_id')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3 text-start">
                            <label class="form-label fw-semibold" for="job_grade_id">{{trans('employee.job_grade_id')}}</label>
                            <select name="job_grade_id" id="job_grade_id" class="form-select px-3">
                                <option disabled {{ old('job_grade_id') ? '' : 'selected' }}>{{ trans('employee.select_job_grade') }}</option>
                                @foreach($job_grades as $grade)
                                    <option value="{{ $grade->id }}" {{ old('job_grade_id') == $grade->id ? 'selected' : '' }}>{{ $grade->name }}</option>
                                @endforeach
                            </select>
                            @error('job_grade_id')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- التعيين ومكان العمل والراتب --}}
                    <div class="row">
                        <div class="col-md-4 mb-3 text-start">
                            <label class="form-label fw-semibold" for="appointment_date">{{trans('employee.appointment_date')}}</label>
                            <input name="appointment_date" type="date" id="appointment_date" class="form-control px-3" value="{{old('appointment_date')}}" />
                            @error('appointment_date')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3 text-start">
                            <label class="form-label fw-semibold" for="workplace_id">{{trans('employee.workplace_id')}}</label>
                            <select name="workplace_id" id="workplace_id" class="form-select px-3">
                                <option disabled {{ old('workplace_id') ? '' : 'selected' }}>{{ trans('employee.select_workplace') }}</option>
                                @foreach($Workplaces as $workplace)
                                    <option value="{{ $workplace->id }}" {{ old('workplace_id') == $workplace->id ? 'selected' : '' }}>{{ $workplace->name }}</option>
                                @endforeach
                            </select>
                            @error('workplace_id')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3 text-start">
                            <label class="form-label fw-semibold" for="basic_salary">{{trans('employee.basic_salary')}}</label>
                            <input name="basic_salary" type="number" step="0.01" min="0" class="form-control px-3" id="basic_salary" placeholder="0.00" value="{{old('basic_salary')}}"/>
                            @error('basic_salary')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- العنوان --}}
                    <div class="mb-3 text-start">
                        <label class="form-label fw-semibold" for="address">{{trans('employee.address')}}</label>
                        <textarea name="address" id="address" class="form-control px-3" placeholder="Enter full address (City, Street, Building...)" rows="2">{{ old('address') }}</textarea>
                        @error('address')
                        <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- المرفقات الفاخرة --}}
                    <div class="mt-4 pt-2">
                        <h5 class="fw-bold text-dark text-start"><i class="bx bx-paperclip me-1"></i> {{trans('employee.attachments')}}</h5>
                        <hr class="my-2">
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3 text-start">
                            <label class="form-label fw-semibold" for="photo">{{trans('employee.photo')}}</label>
                            <input name="attachments[photo]" type="file" id="photo" class="form-control custom-file-input" accept="image/*" />
                            @error('attachments.photo') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-4 mb-3 text-start">
                            <label class="form-label fw-semibold" for="contract">{{trans('employee.contract')}}</label>
                            <input name="attachments[contract]" type="file" id="contract" class="form-control custom-file-input" />
                            @error('attachments.contract') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-4 mb-3 text-start">
                            <label class="form-label fw-semibold" for="id_card_image">{{trans('employee.id_card_image')}}</label>
                            <input name="attachments[id_card_image]" type="file" id="id_card_image" class="form-control custom-file-input" />
                            @error('attachments.id_card_image') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4 text-start">
                            <label class="form-label fw-semibold" for="graduation_certificate">{{trans('employee.graduation_certificate')}}</label>
                            <input name="attachments[graduation_certificate]" type="file" id="graduation_certificate" class="form-control custom-file-input" />
                            @error('attachments.graduation_certificate') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-6 mb-4 text-start">
                            <label class="form-label fw-semibold" for="criminal_record">{{trans('employee.criminal_record')}}</label>
                            <input name="attachments[criminal_record]" type="file" id="criminal_record" class="form-control custom-file-input" />
                            @error('attachments.criminal_record') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="d-flex {{ app()->getLocale() == 'ar' ? 'justify-content-start' : 'justify-content-end' }} mt-2">
                        <button type="submit" class="btn btn-primary fw-bold px-4 py-2 fs-6 shadow-sm">
                            <i class="bx bx-send me-1"></i> {{trans('employee.send')}}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- استايل إصلاح اتجاه وعقدة أزرار الـ File Inputs في المتصفحات للـ RTL --}}
    <style>
        @if(app()->getLocale() == 'ar')
            .custom-file-input::-webkit-file-upload-button {
            float: left !important;
            margin-left: -12px;
            margin-right: 12px;
            border-left: 1px solid #d9dee3;
            border-right: none;
            border-radius: 0.375rem 0 0 0.375rem !important;
        }
        .custom-file-input::file-selector-button {
            float: left !important;
            margin-left: -12px;
            margin-right: 12px;
            border-left: 1px solid #d9dee3;
            border-right: none;
            border-radius: 0.375rem 0 0 0.375rem !important;
        }
        @endif
    </style>
</x-app-layout>
