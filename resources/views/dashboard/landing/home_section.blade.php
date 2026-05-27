<x-app-layout>
    @section('title')
        {{trans('main_trans.Setting_landing_page')}}
    @stop

    <div class="col-xl">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                <h5 class="mb-0 fw-bold text-dark"><i class="bx bx-cog me-1 fs-4"></i> {{trans('main_trans.Setting_landing_page')}}</h5>
            </div>

            <div class="card-body">
                <form action="{{ route('updateHomeSection','test') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        {{-- اسم الشركة --}}
                        <div class="col-md-6 mb-4 text-start">
                            <label class="form-label fw-semibold" for="name_company_ar">{{trans('landing_page.name_company_ar')}}</label>
                            <input name="name_company_ar" type="text" class="form-control px-3" id="name_company_ar" placeholder="Enter Name Company Arabic" value="{{ $settings['name_company']['ar']}}" />
                            @error('name_company_ar')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4 text-start">
                            <label class="form-label fw-semibold" for="name_company_en">{{trans('landing_page.name_company_en')}}</label>
                            <input name="name_company_en" type="text" class="form-control px-3" id="name_company_en" placeholder="Enter Name Company English" value="{{ $settings['name_company']['en']}}" />
                            @error('name_company_en')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        {{-- النص الترحيبي (Title) --}}
                        <div class="col-md-6 mb-4 text-start">
                            <label class="form-label fw-semibold" for="title_ar">{{trans('landing_page.title_ar')}}</label>
                            <input name="title_ar" type="text" class="form-control px-3" id="title_ar" placeholder="Enter Title Arabic" value="{{$settings['title']['ar']}}" />
                            @error('title_ar')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4 text-start">
                            <label class="form-label fw-semibold" for="title_en">{{trans('landing_page.title_en')}}</label>
                            <input name="title_en" type="text" class="form-control px-3" id="title_en" placeholder="Enter Title English" value="{{$settings['title']['en']}}" />
                            @error('title_en')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        {{-- الوصف (Description) --}}
                        <div class="col-md-6 mb-4 text-start">
                            <label class="form-label fw-semibold" for="description_ar">{{trans('landing_page.description_ar')}}</label>
                            <input name="description_ar" type="text" class="form-control px-3" id="description_ar" placeholder="Enter Description Arabic" value="{{$settings['description']['ar']}}" />
                            @error('description_ar')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4 text-start">
                            <label class="form-label fw-semibold" for="description_en">{{trans('landing_page.description_en')}}</label>
                            <input name="description_en" type="text" class="form-control px-3" id="description_en" placeholder="Enter Description English" value="{{$settings['description']['en']}}" />
                            @error('description_en')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- قسم الشعار (Logo) تصفير الهوامش ليتناسق كـ سطر داخلي نظيف --}}
                    <div class="border rounded p-3 mb-4 bg-transparent text-start">
                        <h5 class="fw-bold text-dark mb-3"><i class="bx bx-image me-1"></i> شعار الموقع (Logo)</h5>

                        {{-- حقل الرفع --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">اختر شعار جديد للموقع</label>
                            <input type="file" name="site_logo" class="form-control custom-file-input" accept="image/*">
                            <div class="form-text small text-muted">يفضل رفع صورة بخلفية شفافة (PNG) وبأبعاد متناسقة.</div>
                        </div>

                        {{-- المعاينة وعرض اللوجو الحالي --}}
                        <div class="mt-2">
                            <label class="form-label d-block text-muted small mb-2">الشعار الحالي المعروض في الموقع:</label>
                            <div class="p-2 border rounded bg-white d-inline-block shadow-sm">
                                <img src="{{ asset('storage/' . ($settings['site_logo'] ?? 'settings/default-logo.png')) }}"
                                     alt="Logo" class="img-fluid" style="max-height: 60px; object-fit: contain;">
                            </div>
                        </div>
                    </div>

                    {{-- زر الإرسال المظبوط باتجاه اللغة --}}
                    <div class="d-flex {{ app()->getLocale() == 'ar' ? 'justify-content-start' : 'justify-content-end' }} mt-2">
                        <button type="submit" class="btn btn-primary fw-bold px-4 py-2 fs-6 shadow-sm">
                            <i class="bx bx-save me-1"></i> {{trans('employee.update')}}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- استايل لإصلاح أزرار الملفات في المتصفحات للـ RTL --}}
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
