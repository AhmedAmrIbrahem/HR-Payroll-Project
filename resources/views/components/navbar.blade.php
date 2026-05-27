<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">

    <div class="layout-menu-toggle navbar-nav align-items-xl-center {{ app()->getLocale() == 'ar' ? 'ms-3 ms-xl-0' : 'me-3 me-xl-0' }} d-xl-none">
        <a class="nav-item nav-link px-0 {{ app()->getLocale() == 'ar' ? 'ms-xl-4' : 'me-xl-4' }}" href="javascript:void(0)">
            <i class="bx bx-menu bx-sm"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">

        {{-- 🌐 اختيار اللغة - بيتحاذى تلقائياً حسب اتجاه الصفحة --}}
        <div class="navbar-nav align-items-center navbar-language-dropdown">
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <i class="bx bx-globe fs-4"></i>
                    <span class="align-middle {{ app()->getLocale() == 'ar' ? 'me-1' : 'ms-1' }}">{{ LaravelLocalization::getCurrentLocaleNative() }}</span>
                </a>
                <ul class="dropdown-menu {{ app()->getLocale() == 'ar' ? 'dropdown-menu-end' : 'dropdown-menu-start' }} shadow">
                    @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                        <li>
                            <a class="dropdown-item d-flex align-items-center justify-content-between {{ App::getLocale() == $localeCode ? 'active' : '' }}"
                               rel="alternate"
                               hreflang="{{ $localeCode }}"
                               href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                                <span class="align-middle">{{ $properties['native'] }}</span>
                                @if(App::getLocale() == $localeCode)
                                    <i class="bx bx-check fs-5"></i>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- 🔔 الأيقونات اليمنى: الإشعارات + بروفايل المستخدم (بتاخد ms-auto في الانجليزي و me-auto في العربي) --}}
        <ul class="navbar-nav flex-row align-items-center {{ app()->getLocale() == 'ar' ? 'me-auto' : 'ms-auto' }} navbar-user-icons">

            {{-- الجرس والإشعارات الحية --}}
            <li class="nav-item dropdown-notifications dropdown {{ app()->getLocale() == 'ar' ? 'ms-3' : 'me-3' }}">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                    <i class="bx bx-bell bx-sm"></i>
                    <span id="notification-count" class="badge bg-danger rounded-pill badge-notifications d-none">0</span>
                </a>
                <ul class="dropdown-menu {{ app()->getLocale() == 'ar' ? 'dropdown-menu-start' : 'dropdown-menu-end' }} py-0 shadow" style="width: 320px; max-height: 400px; overflow-y: auto;">
                    <li class="dropdown-menu-header border-bottom">
                        <div class="dropdown-header d-flex align-items-center py-3">
                            <h5 class="text-body mb-0 me-auto fs-6 fw-bold">{{ app()->getLocale() == 'ar' ? 'الإشعارات الحية' : 'Live Notifications' }}</h5>
                        </div>
                    </li>
                    <ul class="list-group list-group-flush" id="notification-list">
                        <li id="no-notifications" class="list-group-item text-center text-muted py-4">
                            {{ app()->getLocale() == 'ar' ? 'لا توجد إشعارات جديدة حالياً' : 'No new notifications' }}
                        </li>
                    </ul>
                </ul>
            </li>

            {{-- بروفايل المستخدم --}}
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                        <img src="{{ asset('assets/img/avatars/1.png') }}" alt="Avatar" class="w-px-40 h-auto rounded-circle" />
                    </div>
                </a>
                <ul class="dropdown-menu {{ app()->getLocale() == 'ar' ? 'dropdown-menu-start' : 'dropdown-menu-end' }} shadow">
                    <li>
                        <a class="dropdown-item" href="{{route('admin.profile.edit')}}">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 {{ app()->getLocale() == 'ar' ? 'ms-3' : 'me-3' }}">
                                    <div class="avatar avatar-online">
                                        <img src="{{ asset('assets/img/avatars/1.png') }}" alt="Avatar" class="w-px-40 h-auto rounded-circle" />
                                    </div>
                                </div>
                                <div class="flex-grow-1 text-start">
                                    <span class="fw-semibold d-block" style="font-size: 14px;">{{ Auth::user()->name }}</span>
                                    <small class="text-muted" style="font-size: 11px;">{{ Auth::user()->email }}</small>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li><div class="dropdown-divider"></div></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); this.closest('form').submit();">
                                <i class="bx bx-power-off {{ app()->getLocale() == 'ar' ? 'ml-2' : 'me-2' }} text-danger"></i>
                                <span class="align-middle">{{ app()->getLocale() == 'ar' ? 'تسجيل الخروج' : 'Log Out' }}</span>
                            </a>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>

{{-- ⚡ ستايل هندسي لإصلاح شقلبة وتداخل الأيقونات في العربي بدون ملفات CSS خارجية ⚡ --}}
@if(app()->getLocale() == 'ar')
    <style>
        /* شحن قائمة البروفايل والجرس أقصى اليسار في العربي */
        .navbar-user-icons {
            margin-right: auto !important;
            margin-left: 0 !important;
        }
        /* دفع زر اللغة أقصى اليمين */
        .navbar-language-dropdown {
            margin-left: auto !important;
            margin-right: 0 !important;
        }
        /* تنسيق محاذاة النص والبادينج داخل حاقن الإشعارات الحية */
        #notification-list .list-group-item {
            text-align: right !important;
        }
        #notification-list .me-3 {
            margin-left: 1rem !important;
            margin-right: 0 !important;
        }
    </style>
@endif

{{-- كود Pusher والـ Scripts يظل كما هو تماماً دون تعديل --}}
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
    Pusher.logToConsole = true;
    var pusher = new Pusher('d13c8497bb440783e82c', {
        cluster: 'eu',
        forceTLS: true,
        enabledTransports: ['ws', 'wss'],
        encrypted: true,
        authEndpoint: '/broadcasting/auth',
        auth: {
            headers: {
                'X-CSRF-Token': '{{ csrf_token() }}'
            }
        }
    });

    var channel = pusher.subscribe('private-App.Models.User.1');
    channel.bind('Illuminate\\Notifications\\Events\\BroadcastNotificationCreated', function(data) {
        playNotificationSound();
        var noNotiElement = document.getElementById('no-notifications');
        if (noNotiElement) { noNotiElement.remove(); }

        var countElement = document.getElementById('notification-count');
        if (countElement) {
            var currentCount = parseInt(countElement.innerText) || 0;
            countElement.innerText = currentCount + 1;
            countElement.classList.remove('d-none');
        }

        var listElement = document.getElementById('notification-list');
        if (listElement) {
            var clientName = data.client_name || 'عميل جديد';
            // جعل التصميم يدعم اتجاه العربي داخل جافا سكريبت أيضاً بالـ flex-row-reverse أو الـ اتجاه المظبوط
            var isAr = '{{ app()->getLocale() }}' === 'ar';
            var marginClass = isAr ? 'ms-3' : 'me-3';
            var textAlign = isAr ? 'text-right' : 'text-start';

            var newNotificationHtml = `
                <li class="list-group-item list-group-item-action dropdown-notifications-item" style="text-align: ${isAr ? 'right' : 'left'} !important;">
                    <div class="d-flex">
                        <div class="flex-shrink-0 ${marginClass}">
                            <div class="avatar avatar-sm">
                                <span class="avatar-initial rounded-circle bg-label-primary" style="padding: 6px; display: inline-flex;">
                                    <i class="bx bx-message-detail fs-5"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-bold text-dark" style="font-size: 13px;">رسالة تواصل جديدة ✉️</h6>
                            <p class="mb-0 text-muted" style="font-size: 12px; white-space: normal;">قام ${clientName} بإرسال رسالة بخصوص استفسار جديد.</p>
                            <small class="text-primary fw-semibold" style="font-size: 11px;">الآن</small>
                        </div>
                    </div>
                </li>
            `;
            listElement.insertAdjacentHTML('afterbegin', newNotificationHtml);
        }
    });

    function playNotificationSound() {
        var audio = new Audio("{{ asset('assets/audio/notification.mp3') }}");
        audio.play().catch(function(error) {
            console.log("Audio block: ", error);
        });
    }
</script>
