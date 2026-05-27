<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" class="light-style customizer-hide" data-theme="theme-default">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>{{ app()->getLocale() == 'ar' ? 'استعادة كلمة المرور - لوحة التحكم' : 'Forgot Password - Dashboard' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />

    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-auth.css') }}" />

    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>

    <style>
        @if(app()->getLocale() == 'ar')
            body, h4, p, label, input, button, small, span, a {
            font-family: 'Public Sans', 'Cairo', 'Segoe UI', sans-serif !important;
            text-align: right !important;
        }
        .app-brand {
            display: flex !important;
            justify-content: center !important;
        }
        @endif
    </style>
</head>

<body class="bg-light">
<div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner py-4">

            <div class="card position-relative shadow-sm" style="overflow: visible;">

                <div class="position-absolute top-0 {{ app()->getLocale() == 'ar' ? 'start-0 mt-3 ms-3' : 'end-0 mt-3 me-3' }}" style="z-index: 1050;">
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle px-3" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="bx bx-globe me-1"></i>
                            {{ app()->getLocale() == 'ar' ? 'العربية' : 'English' }}
                        </button>
                        <ul class="dropdown-menu {{ app()->getLocale() == 'ar' ? 'dropdown-menu-start' : 'dropdown-menu-end' }} shadow" aria-labelledby="dropdownMenuButton">
                            @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                                <li>
                                    <a class="dropdown-item d-flex align-items-center justify-content-between {{ app()->getLocale() == $localeCode ? 'active' : '' }}"
                                       rel="alternate"
                                       hreflang="{{ $localeCode }}"
                                       href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                                        <span>{{ $properties['native'] }}</span>
                                        @if(app()->getLocale() == $localeCode)
                                            <i class="bx bx-check fs-5"></i>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="card-body mt-4">

                    <div class="app-brand justify-content-center mb-4">
                        <a href="#" class="app-brand-link gap-2 text-decoration-none">
                            <span class="app-brand-text demo text-body fw-bolder text-capitalize text-indigo-600 fs-3">Smart HR</span>
                        </a>
                    </div>

                    <h4 class="mb-2 fw-bold text-dark">
                        {{ app()->getLocale() == 'ar' ? 'نسيت كلمة المرور؟ 🔒' : 'Forgot Password? 🔒' }}
                    </h4>
                    <p class="mb-4 text-muted" style="font-size: 13px; line-height: 1.5;">
                        {{ app()->getLocale() == 'ar'
                            ? 'لا توجد مشكلة. فقط أدخل بريدك الإلكتروني وسنرسل لك رابطاً لإعادة تعيين كلمة مرور جديدة للاختيار من بينها.'
                            : "Enter your email and we'll send you instructions to reset your password"
                        }}
                    </p>

                    @if (session('status'))
                        <div class="alert alert-solid-primary alert-dismissible d-flex align-items-center" role="alert">
                            <i class="bx bx-xs bx-mail-send me-2"></i>
                            <div class="fw-semibold text-start">{{ session('status') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form id="formAuthentication" class="mb-3" action="{{ route('password.email') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label d-block">{{ app()->getLocale() == 'ar' ? 'البريد الإلكتروني' : 'Email Address' }}</label>
                            <input
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                id="email"
                                name="email"
                                placeholder="{{ app()->getLocale() == 'ar' ? 'أدخل بريدك الإلكتروني' : 'Enter your email' }}"
                                value="{{ old('email') }}"
                                required
                                autofocus
                            />
                            @error('email')
                            <div class="invalid-feedback d-block text-start">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <button class="btn btn-primary d-flex justify-content-center align-items-center w-100 fw-bold" type="submit">
                                {{ app()->getLocale() == 'ar' ? 'إرسال رابط إعادة التعيين' : 'Send Reset Link' }}
                            </button>
                        </div>
                    </form>

                    <div class="text-center">
                        <a href="{{ route('login') }}" class="d-flex align-items-center justify-content-center text-decoration-none small fw-semibold">
                            @if(app()->getLocale() == 'ar')
                                <i class="bx bx-chevron-right scaleX-n1-rtl bx-sm me-1"></i>
                                العودة لتسجيل الدخول
                            @else
                                <i class="bx bx-chevron-left scaleX-n1-rtl bx-sm me-1"></i>
                                Back to login
                            @endif
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
