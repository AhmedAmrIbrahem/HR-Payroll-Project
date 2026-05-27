<x-app-layout>
    @section('title')
        {{trans('main_trans.Setting_landing_page')}}
    @stop

    <div class="col-xl">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                <h5 class="mb-0 fw-bold text-dark"><i class="bx bx-info-circle me-1 fs-4"></i> {{trans('landing_page.about_section_title') ?? 'إعدادات سيكشن عن المؤسسة'}}</h5>
            </div>

            <div class="card-body">
                <form action="{{ route('updateAboutSection', 'test') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        {{-- نص عن المؤسسة بالعربي --}}
                        <div class="col-md-6 mb-4 text-start">
                            <label class="form-label fw-semibold" for="about_text_ar">{{trans('landing_page.about_text_ar')}}</label>
                            <input name="about_text_ar" type="text" class="form-control px-3" id="about_text_ar" placeholder="Enter About Text Arabic" value="{{ $settings['about_text']['ar'] ?? '' }}" />
                            @error('about_text_ar')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- نص عن المؤسسة بالإنجليزي --}}
                        <div class="col-md-6 mb-4 text-start">
                            <label class="form-label fw-semibold" for="about_text_en">{{trans('landing_page.about_text_en')}}</label>
                            <input name="about_text_en" type="text" class="form-control px-3" id="about_text_en" placeholder="Enter About Text English" value="{{ $settings['about_text']['en'] ?? '' }}" />
                            @error('about_text_en')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- حقل رفع صورة سيكشن عن المؤسسة والمعاينة --}}
                    <div class="border rounded p-3 mb-4 bg-transparent text-start">
                        <h6 class="fw-bold text-dark mb-3"><i class="bx bx-image me-1"></i> صورة سيكشن عن المؤسسة</h6>

                        <div class="mb-3">
                            <input name="about_image" type="file" class="form-control custom-file-input" id="about_image" accept="image/*" />
                            @error('about_image')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                        @if(isset($settings['about_image']) && $settings['about_image'] != '')
                            <div class="mt-2">
                                <label class="form-label d-block text-muted small mb-2">الصورة الحالية في اللاندنج بيدج:</label>
                                <div class="p-2 border rounded bg-white d-inline-block shadow-sm">
                                    <img src="{{ asset('storage/' . $settings['about_image']) }}" alt="About Us Current Image" class="img-fluid" style="max-height: 100px; object-fit: contain;">
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- زر الإرسال المظبوط باتجاه اللغة --}}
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
