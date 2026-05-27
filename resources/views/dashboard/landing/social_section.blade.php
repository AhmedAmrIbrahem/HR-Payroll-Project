<x-app-layout>
    @section('title')
        {{trans('main_trans.Setting_landing_page')}}
    @stop

    <div class="col-xl">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                <h5 class="mb-0 fw-bold text-dark"><i class="bx bx-share-alt me-1 fs-4"></i> {{trans('landing_page.social_section_title') ?? 'إعدادات مواقع التواصل الاجتماعي'}}</h5>
            </div>

            <div class="card-body">
                <form action="{{ route('updateSocialSection', 'test') }}" method="post">
                    @csrf
                    <div class="row">

                        {{-- Instagram --}}
                        <div class="col-md-6 mb-4 text-start">
                            <label class="form-label fw-semibold" for="instagramUrl">{{trans('landing_page.Instagram')}}</label>
                            <input name="instagramUrl" type="text" class="form-control px-3" id="instagramUrl" placeholder="Enter Instagram Url" value="{{ $settings['instagramUrl']}}" />
                            @error('instagramUrl')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Phone --}}
                        <div class="col-md-6 mb-4 text-start">
                            <label class="form-label fw-semibold" for="phone">{{trans('landing_page.phone')}}</label>
                            <input name="phone" type="text" class="form-control px-3" id="phone" placeholder="Enter Phone Number" value="{{ $settings['phone']}}" />
                            @error('phone')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Whatsapp --}}
                        <div class="col-md-6 mb-4 text-start">
                            <label class="form-label fw-semibold" for="whatsapp">{{trans('landing_page.whatsapp')}}</label>
                            <input name="whatsapp" type="text" class="form-control px-3" id="Whatsapp" placeholder="Enter whatsapp" value="{{ $settings['whatsapp']}}" />
                            @error('whatsapp')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Linkedin --}}
                        <div class="col-md-6 mb-4 text-start">
                            <label class="form-label fw-semibold" for="linkedinUrl">{{trans('landing_page.linkedin')}}</label>
                            <input name="linkedinUrl" type="text" class="form-control px-3" id="linkedinUrl" placeholder="Enter linkedinUrl" value="{{ $settings['linkedinUrl']}}" />
                            @error('linkedinUrl')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Facebook --}}
                        <div class="col-md-6 mb-4 text-start">
                            <label class="form-label fw-semibold" for="facebook">{{trans('landing_page.facebook')}}</label>
                            <input name="facebookUrl" type="text" class="form-control px-3" id="facebook" placeholder="Enter Facebook Url" value="{{ $settings['facebookUrl']}}" />
                            @error('facebookUrl')
                            <div class="alert alert-danger mt-1 small py-1 px-2">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    {{-- زر التحديث المظبوط باتجاه اللغة --}}
                    <div class="d-flex {{ app()->getLocale() == 'ar' ? 'justify-content-start' : 'justify-content-end' }} mt-2">
                        <button type="submit" class="btn btn-primary fw-bold px-4 py-2 fs-6 shadow-sm">
                            <i class="bx bx-save me-1"></i> {{trans('employee.update')}}
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
