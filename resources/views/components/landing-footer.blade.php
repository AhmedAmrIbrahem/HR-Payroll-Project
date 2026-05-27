@props(['settings'])
<footer class="bg-gray-950 text-white py-12 mt-16 border-t border-gray-800/50">
    <div class="container mx-auto px-6 sm:px-12">

        <div class="flex flex-col md:flex-row justify-between items-center md:items-start gap-12 pb-8">

            <div class="flex flex-col items-center md:items-start text-center md:text-start max-w-sm w-full md:w-auto">
                <div class="flex items-center gap-3 mb-4">
                    @if(isset($settings['site_logo']) && $settings['site_logo'])
                        <img src="{{ asset('storage/' . $settings['site_logo']) }}"
                             alt="{{ $settings['name_company'][app()->getLocale()] ?? 'Logo' }}"
                             class="h-12 w-auto object-contain drop-shadow-md">
                    @endif
                    <div class="font-extrabold text-2xl tracking-wide text-indigo-400">
                        {{ $settings['name_company'][app()->getLocale()] ?? '' }}
                    </div>
                </div>

                <p class="text-gray-400 text-sm leading-relaxed mb-4 hidden md:block">
                    {{$settings['footer_title'][app()->getLocale()]??''}}
                </p>

                <div class="flex gap-3 mb-4">
                    @if(isset($settings['facebookUrl']))
                        <a href="{{ $settings['facebookUrl'] }}" target="_blank" class="w-9 h-9 flex items-center justify-center rounded-full bg-gray-900 border border-gray-800 text-gray-400 hover:text-white hover:bg-blue-600 hover:border-blue-600 transition-all duration-300 shadow-sm">
                            <i class="fab fa-facebook text-base"></i>
                        </a>
                    @endif

                    @if(isset($settings['linkedinUrl']))
                        <a href="{{ $settings['linkedinUrl'] }}" target="_blank" class="w-9 h-9 flex items-center justify-center rounded-full bg-gray-900 border border-gray-800 text-gray-400 hover:text-white hover:bg-blue-500 hover:border-blue-500 transition-all duration-300 shadow-sm">
                            <i class="fab fa-linkedin text-base"></i>
                        </a>
                    @endif

                    @if(isset($settings['instagramUrl']))
                        <a href="{{ $settings['instagramUrl'] }}" target="_blank" class="w-9 h-9 flex items-center justify-center rounded-full bg-gray-900 border border-gray-800 text-gray-400 hover:text-white hover:bg-gradient-to-tr hover:from-yellow-500 hover:to-purple-600 transition-all duration-300 shadow-sm">
                            <i class="fab fa-instagram text-base"></i>
                        </a>
                    @endif

                    @if(isset($settings['whatsapp']))
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['whatsapp']) }}" target="_blank" class="w-9 h-9 flex items-center justify-center rounded-full bg-gray-900 border border-gray-800 text-gray-400 hover:text-white hover:bg-green-500 hover:border-green-500 transition-all duration-300 shadow-sm">
                            <i class="fab fa-whatsapp text-base"></i>
                        </a>
                    @endif
                </div>

                @if(isset($settings['phone']))
                    <a href="tel:{{ $settings['phone'] }}" class="inline-flex items-center gap-2.5 text-gray-300 hover:text-indigo-400 transition-all duration-300 text-sm bg-gray-900/50 px-4 py-2 rounded-lg border border-gray-800/80">
                        <span class="font-medium tracking-wider" dir="ltr">{{ $settings['phone'] }}</span>
                        <i class="fas fa-phone-alt text-xs text-indigo-400"></i>
                    </a>
                @endif
            </div>

            <div class="flex flex-col items-center md:items-start gap-4 w-full md:w-auto md:pe-20">
                <h5 class="text-indigo-400 font-bold text-sm uppercase tracking-wider mb-1">
                    {{ app()->getLocale() == 'ar' ? 'روابط سريعة' : 'Quick Links' }}
                </h5>

                <div class="grid grid-cols-2 gap-x-12 gap-y-3.5 text-center md:text-start">
                    <a href="/" class="text-sm text-gray-400 hover:text-indigo-400 transition-colors duration-200">
                        {{ app()->getLocale() == 'ar' ? 'الرئيسية' : 'Home' }}
                    </a>
                    <a href="#employees" class="text-sm text-gray-400 hover:text-indigo-400 transition-colors duration-200">
                        {{ app()->getLocale() == 'ar' ? 'الموظفين' : 'Employees' }}
                    </a>
                    <a href="#about" class="text-sm text-gray-400 hover:text-indigo-400 transition-colors duration-200">
                        {{ app()->getLocale() == 'ar' ? 'عن المؤسسة' : 'About Us' }}
                    </a>
                    <a href="#ContactUs" class="text-sm text-gray-400 hover:text-indigo-400 transition-colors duration-200">
                        {{ app()->getLocale() == 'ar' ? 'تواصل معنا' : 'Contact Us' }}
                    </a>
                    <a href="#features" class="text-sm text-gray-400 hover:text-indigo-400 transition-colors duration-200 col-span-2 md:col-span-1">
                        {{ app()->getLocale() == 'ar' ? 'لماذا تختارنا' : 'Why Choose Us' }}
                    </a>
                </div>
            </div>

        </div>

        <div class="border-t border-gray-900 pt-6 mt-2 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs sm:text-sm text-gray-500">
            <p class="tracking-wide">
                {{ app()->getLocale() == 'ar' ? 'جميع الحقوق محفوظة' : 'All Rights Reserved' }} &copy; {{ date('Y') }}
                <span class="text-indigo-400 font-semibold ms-1">{{ $settings['name_company'][app()->getLocale()] ?? '' }}</span>
            </p>
            <p class="text-gray-600 text-xs">Handcrafted for ❤️ Smart HR Systems</p>
        </div>
    </div>
</footer>
