<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['title'][app()->getLocale()] ?? 'Landing Page' }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap');
        body { font-family: 'Cairo', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

<x-landing-nav :settings="$settings" />

<main>
    <section class="py-20 bg-white text-center border-b border-gray-100">
        <div class="container mx-auto px-6">
            <h1 class="text-4xl md:text-5xl font-bold mb-4 text-gray-900 leading-tight">
                {{ $settings['title'][app()->getLocale()]}}
            </h1>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                {{ $settings['description'][app()->getLocale()]}}
            </p>
            <div class="mt-8">
                <a href="#about" class="bg-indigo-600 text-white px-8 py-3 rounded-md font-bold hover:bg-indigo-700 transition">
                    {{ app()->getLocale() == 'ar' ? 'اكتشف المزيد' : 'Learn More' }}
                </a>
            </div>
        </div>
    </section>

    <section id="about" class="py-16 bg-white">
        <div class="container mx-auto px-6 flex flex-col md:flex-row items-center gap-12">

            <div class="md:w-1/2">
                <h2 class="text-3xl font-bold text-gray-800 mb-4 border-s-4 border-indigo-600 ps-4">
                    {{ app()->getLocale() == 'ar' ? 'عن المؤسسة' : 'About Us' }}
                </h2>
                <p class="text-gray-600 leading-relaxed text-lg">
                    {{ $settings['about_text'][app()->getLocale()] }}
                </p>
            </div>

            <div class="w-full md:w-1/2">
                {{-- شيلنا shadow-md والـ Border من هنا --}}
                <div class="w-full aspect-[4/3] rounded-2xl overflow-hidden bg-gray-50">

                    <img src="{{ asset('storage/' . ($settings['about_image'] ?? 'settings/about.jpg')) }}"
                         alt="About Us"
                         class="w-full h-full object-cover object-center transition-transform duration-500 hover:scale-105">
                </div>
            </div>

        </div>
    </section>

    <section id="features" class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800">
                    {{ app()->getLocale() == 'ar' ? 'لماذا تختارنا؟' : 'Why Choose Us?' }}
                </h2>
                <div class="mt-2 h-1 w-20 bg-indigo-600 mx-auto rounded"></div>
            </div>


            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                @for($i = 1; $i <= 5; $i++)
                    @if(isset($settings["feature_{$i}_title"]))
                        <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-shadow text-center">

                            <div class="text-indigo-600 text-4xl mb-4">
                                <i class="fas fa-star"></i>
                            </div>

                            <h3 class="font-bold text-xl mb-2">
                                {{ $settings["feature_{$i}_title"][app()->getLocale()] ?? '' }}
                            </h3>

                            <p class="text-gray-500 text-sm">
                                {{ $settings["feature_{$i}_desc"][app()->getLocale()] ?? '' }}
                            </p>

                        </div>
                    @endif
                @endfor

            </div>
            </div>



    </section>

    <section id="employees" class="py-16 bg-white">
        <div class="container mx-auto px-6">

            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800">
                    {{ app()->getLocale() == 'ar' ? 'فريق العمل' : 'Our Team' }}
                </h2>
                <div class="mt-2 h-1 w-20 bg-indigo-600 mx-auto rounded"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

                @forelse($employees as $employee)
                    <div class="bg-gray-50 rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all group">

                        {{-- صورة الموظف --}}
                        <div class="h-72 overflow-hidden bg-gray-200">
                            @php
                                $photo = $employee->attachments->where('file_type', 'photo')->first();
                            @endphp

                            @if($photo)
                                <img src="{{ asset('storage/employees/' . $photo->file_path) }}"
                                     alt="{{ $employee->name }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="flex items-center justify-center h-full">
                                    <i class="fas fa-user text-gray-400 text-5xl"></i>
                                </div>
                            @endif
                        </div>

                        <div class="p-6 text-center">
                            <h3 class="font-bold text-xl text-gray-900">{{ $employee->name }}</h3>
                            <p class="text-indigo-600 text-sm mb-4">{{ $employee->specializations->name ?? 'موظف' }}</p>
                        </div>
                    </div>
                @empty

                    <div class="col-span-full text-center text-gray-500">
                        لا يوجد موظفين لعرضهم حالياً.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

<hr>

         {{--تواصل معنا--}}
    <section id="ContactUs" class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4">

            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800">
                    {{ (app()->getLocale() == 'ar' ? 'تواصل معنا' : 'Contact Us') }}
                </h2>
                <div class="mt-2 h-1 w-20 bg-indigo-600 mx-auto rounded"></div>
            </div>

            <form action="{{ route('contact-us.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ app()->getLocale() == 'ar' ? 'الاسم بالكامل' : 'Full Name' }}
                        </label>
                        <input type="text" name="name" required
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                               placeholder="{{ app()->getLocale() == 'ar' ? 'أدخل اسمك الثلاثي' : 'Enter your full name' }}" value="{{ old('name') }}">
                        @error('name')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ app()->getLocale() == 'ar' ? 'البريد الإلكتروني' : 'Email Address' }}
                        </label>
                        <input type="email" name="email" required
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                               placeholder="name@example.com" value="{{ old('email') }}">
                        @error('email')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ app()->getLocale() == 'ar' ? 'رقم الهاتف' : 'Phone Number' }}
                        </label>
                        <input type="tel" name="phone" required
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}"
                               placeholder="{{ app()->getLocale() == 'ar' ? '01xxxxxxxxx' : 'e.g. 01xxxxxxxxx' }}" value="{{ old('phone') }}">
                        @error('phone')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            {{ app()->getLocale() == 'ar' ? 'نوع الخدمة المطلوبة' : 'Required Service' }}
                        </label>
                        <select name="service_type" required
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition bg-white">
                            <option value="" disabled {{ old('service_type') ? '' : 'selected' }}>
                                {{ app()->getLocale() == 'ar' ? 'اختر الخدمة...' : 'Select a service...' }}
                            </option>
                            <option value="1" {{ old('service_type') == '1' ? 'selected' : '' }}>
                                {{ app()->getLocale() == 'ar' ? 'استشارات موارد بشرية' : 'HR Consulting' }}
                            </option>
                            <option value="2" {{ old('service_type') == '2' ? 'selected' : '' }}>
                                {{ app()->getLocale() == 'ar' ? 'خدمات توظيف' : 'Recruitment Services' }}
                            </option>
                        </select>
                        @error('service_type')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>


                <div class="block">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        {{ app()->getLocale() == 'ar' ? 'تفاصيل الرسالة' : 'Message Details' }}
                    </label>
                    <textarea name="message" rows="5" required
                              class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition resize-none"
                              placeholder="{{ app()->getLocale() == 'ar' ? 'اكتب تفاصيل استفسارك هنا...' : 'Write your inquiry details here...' }}">{{ old('message') }}</textarea>
                    @error('message')
                    <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="text-center pt-2">
                    <button type="submit"
                            class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg shadow-md hover:shadow-lg transition duration-300 transform hover:-translate-y-0.5">
                        {{ app()->getLocale() == 'ar' ? 'إرسال الرسالة' : 'Send Message' }}
                    </button>
                </div>

            </form>
        </div>
    </section>

    <hr>
</main>

<x-landing-footer :settings="$settings" />

</body>
</html>
