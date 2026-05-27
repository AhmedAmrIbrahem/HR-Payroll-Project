<nav class="bg-white p-4 shadow-sm border-b">
    <div class="container mx-auto flex justify-between items-center">

        <a href="{{ url('/') }}" class="flex items-center">
            @if(isset($settings['site_logo']) && $settings['site_logo'] != '')
                <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="Logo" class="h-10 w-auto object-contain">
            @else
                <span class="text-2xl font-bold text-indigo-600">تعلم</span>
            @endif
        </a>

        <ul class="flex gap-6 items-center">
            {{-- الرئيسية --}}
            <li>
                <a href="/" class="hover:text-indigo-600">
                    {{ app()->getLocale() == 'ar' ? 'الرئيسية' : 'Home' }}
                </a>
            </li>

            {{-- عن الشركة --}}
            <li>
                <a href="#about" class="hover:text-indigo-600">
                    {{ app()->getLocale() == 'ar' ? ' عن المؤسسة' : 'About Us' }}
                </a>
            </li>

            {{-- لماذا تختارنا --}}
            <li>
                <a href="#features" class="hover:text-indigo-600">
                    {{ app()->getLocale() == 'ar' ? 'لماذا تختارنا' : 'Why Choose Us' }}
                </a>
            </li>

            {{-- الموظفين --}}
            <li>
                <a href="#employees" class="hover:text-indigo-600">
                    {{ app()->getLocale() == 'ar' ? 'الموظفين' : 'Employees' }}
                </a>
            </li>



            {{-- التواصل --}}
            <li>
                <a href="#ContactUs" class="hover:text-indigo-600">
                    {{ app()->getLocale() == 'ar' ? 'تواصل معنا' : 'ContactUs' }}
                </a>
            </li>

            {{-- زرار تغيير اللغة --}}
            <li>
                <a href="{{ LaravelLocalization::getLocalizedURL(app()->getLocale() == 'ar' ? 'en' : 'ar') }}" class="px-3 py-1 border border-indigo-600 text-indigo-600 rounded text-sm hover:bg-indigo-600 hover:text-white transition-colors">
                    {{ app()->getLocale() == 'ar' ? 'English' : 'العربية' }}
                </a>
            </li>
        </ul>
    </div>
</nav>
