<!DOCTYPE html>
<html
    lang="{{ app()->getLocale() }}"
    dir="{{ LaravelLocalization::getCurrentLocaleDirection() }}"
    class="light-style layout-menu-fixed"
    data-theme="theme-default"
>
<head>
    <x-head />
</head>

<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

        <x-sidebar />

        <div class="layout-page">

            <x-navbar />

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    {{ $slot }}
                </div>

                <x-footer />

                <div class="content-backdrop fade"></div>
            </div>
        </div>
    </div>
    <div class="layout-overlay layout-menu-toggle"></div>
</div>

<x-footer-scripts />

</body>
</html>
