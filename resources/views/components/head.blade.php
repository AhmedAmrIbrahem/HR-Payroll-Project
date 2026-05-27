<meta charset="utf-8" />
<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
/>

<title>@yield('title')</title>

<meta name="description" content="" />

<link rel="icon" type="image/x-icon" href="{{asset('assets/img/favicon/favicon.ico')}}" />

<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link
    href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Cairo:wght@300;400;600;700&display=swap"
    rel="stylesheet"
/>

<link rel="stylesheet" href="{{asset('assets/vendor/fonts/boxicons.css')}}" />

<link rel="stylesheet" href="{{asset('assets/vendor/css/core.css')}}" class="template-customizer-core-css" />
<link rel="stylesheet" href="{{asset('assets/vendor/css/theme-default.css')}}" class="template-customizer-theme-css" />
<link rel="stylesheet" href="{{asset('assets/css/demo.css')}}" />

<link rel="stylesheet" href="{{asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/apex-charts/apex-charts.css')}}">


<script src="{{asset('assets/vendor/js/helpers.js')}}"></script>
<script src="{{asset('assets/js/config.js')}}"></script>

@if(app()->getLocale() == 'ar')
    <style>
        /* ضبط الخط العربي الاحترافي */
        body, .menu-inner, h1, h2, h3, h4, h5, h6, table, .btn, label, input, select, textarea, span, small, .dropdown-item {
            font-family: 'Cairo', 'Public Sans', 'Segoe UI', sans-serif !important;
        }

        /* شحن السايدبار على اليمين بالملي */
        #layout-menu {
            right: 0 !important;
            left: auto !important;
            border-left: 1px solid #d9dee3 !important;
            border-right: none !important;
        }

        /* إزاحة المحتوى الرئيسي لليسار لترك مساحة للسايدبار الأيمن */
        @media (min-width: 1200px) {
            .layout-menu-fixed .layout-page {
                padding-right: 16.25rem !important;
                padding-left: 0 !important;
            }
        }

        /* ضبط محاذاة النصوص والقوائم داخل الجداول والكروت */
        .text-start, th, td, label, .card-header, .card-body {
            text-align: right !important;
        }

        .text-end {
            text-align: left !important;
        }

        /* ضبط اتجاه السهم الصغير في القوائم المنسدلة للسايدبار */
        .menu-vertical .menu-item .menu-toggle::after {
            transform: translateY(-50%) rotate(135deg) !important;
        }
        .menu-vertical .menu-item.open > .menu-toggle::after {
            transform: translateY(-50%) rotate(45deg) !important;
        }

        /* سهم الـ Breadcrumb الترحيبي */
        .scaleX-n1-rtl {
            transform: scaleX(-1) !important;
        }

        /* 📱 ⚡ إصلاح تفتيت السايدبار والـ Responsive في الشاشات الصغيرة للموبايل ⚡ */
        @media (max-width: 1199.98px) {
            #layout-menu {
                transform: translateX(100%) !important;
                left: auto !important;
                right: 0 !important;
            }

            .layout-menu-expanded #layout-menu {
                transform: translateX(0) !important;
            }

            .layout-menu-toggle {
                left: auto !important;
                right: 16.25rem !important;
            }

            .layout-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(0, 0, 0, 0.5) !important;
                z-index: 1040 !important;
                display: none;
            }

            .layout-menu-expanded .layout-overlay {
                display: block !important;
            }
        }
    </style>
@endif
