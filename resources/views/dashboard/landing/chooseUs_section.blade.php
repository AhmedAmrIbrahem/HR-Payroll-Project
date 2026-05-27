<x-app-layout>
    @section('title')
        {{trans('main_trans.Setting_landing_page')}}
    @stop

    <div class="card">
        <div class="card-body">

            <form action="{{ route('updateChooseUsSection', 'test') }}" method="post">
                @csrf

                <div class="accordion mt-3" id="featuresAccordion">

                    @for($i = 1; $i <= 3; $i++)

                        <div class="card accordion-item {{ $i == 1 ? 'active' : '' }}">
                            <h2 class="accordion-header" id="heading{{ $i }}">
                                <button type="button" class="accordion-button {{ $i == 1 ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#accordion{{ $i }}" aria-expanded="{{ $i == 1 ? 'true' : 'false' }}" aria-controls="accordion{{ $i }}">
                                    <i class="bx bx-star me-2"></i> إعدادات الميزة رقم {{ $i }}
                                </button>
                            </h2>

                            <div id="accordion{{ $i }}" class="accordion-collapse collapse {{ $i == 1 ? 'show' : '' }}" data-bs-parent="#featuresAccordion">
                                <div class="accordion-body">
                                    <div class="row">
                                        {{-- Title Arabic --}}
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">عنوان الميزة رقم {{ $i }} (بالعربي)</label>
                                            <input name="feature_{{ $i }}_title_ar" type="text" class="form-control" value="{{ $settings['feature_' . $i . '_title']['ar'] ?? '' }}" />
                                        </div>

                                        {{-- Title English --}}
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">عنوان الميزة رقم {{ $i }} (بالإنجليزي)</label>
                                            <input name="feature_{{ $i }}_title_en" type="text" class="form-control" value="{{ $settings['feature_' . $i . '_title']['en'] ?? '' }}" />
                                        </div>

                                        {{-- Description Arabic --}}
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">وصف الميزة رقم {{ $i }} (بالعربي)</label>
                                            <textarea name="feature_{{ $i }}_desc_ar" class="form-control" rows="2">{{ $settings['feature_' . $i . '_desc']['ar'] ?? '' }}</textarea>
                                        </div>

                                        {{-- Description English --}}
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">وصف الميزة رقم {{ $i }} (بالإنجليزي)</label>
                                            <textarea name="feature_{{ $i }}_desc_en" class="form-control" rows="2">{{ $settings['feature_' . $i . '_desc']['en'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endfor

                </div>
                <button type="submit" class="btn btn-primary mt-3">{{trans('employee.update')}}</button>

            </form>
        </div>
    </div>
</x-app-layout>
