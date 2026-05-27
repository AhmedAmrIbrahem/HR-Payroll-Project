<x-app-layout>
    @section('title')
        {{ app()->getLocale() == 'ar' ? 'تعديل بيانات البروفايل' : 'Edit Profile' }}
    @stop

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">{{ app()->getLocale() == 'ar' ? 'إعدادات الحساب /' : 'Account Settings /' }}</span>
            {{ app()->getLocale() == 'ar' ? 'الملف الشخصي' : 'Profile' }}
        </h4>

        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <h5 class="card-header fw-bold">{{ app()->getLocale() == 'ar' ? 'بيانات الحساب والبروفايل' : 'Profile Information' }}</h5>

                    <div class="card-body">
                        {{-- رسالة النجاح --}}
                        @if (session('status') === 'profile-updated')
                            <div class="alert alert-success alert-dismissible" role="alert">
                                {{ app()->getLocale() == 'ar' ? 'تم تحديث البيانات وكلمة المرور بنجاح!' : 'Profile and password updated successfully!' }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form id="formAccountSettings" method="POST" action="{{ route('admin.profile.update') }}">
                            @csrf
                            @method('put')

                            <div class="row">
                                {{-- حقل الاسم --}}
                                <div class="mb-3 col-md-6">
                                    <label for="name" class="form-label">{{ app()->getLocale() == 'ar' ? 'الاسم بالكامل' : 'Full Name' }}</label>
                                    <input class="form-control @error('name') is-invalid @enderror" type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" autofocus />
                                    @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- حقل البريد الإلكتروني --}}
                                <div class="mb-3 col-md-6">
                                    <label for="email" class="form-label">{{ app()->getLocale() == 'ar' ? 'البريد الإلكتروني' : 'Email Address' }}</label>
                                    <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" />
                                    @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- خط فاصل شيك لتعديل الباسورد --}}
                                <div class="col-md-12">
                                    <hr class="my-4" />
                                    <h5 class="fw-bold mb-3 text-warning">🔒 {{ app()->getLocale() == 'ar' ? 'تغيير كلمة المرور (اتركها فارغة إذا لم ترد التغيير)' : 'Update Password (Leave blank to keep current)' }}</h5>
                                </div>

                                {{-- حقل كلمة المرور الجديدة --}}
                                <div class="mb-3 col-md-6 form-password-toggle">
                                    <label for="password" class="form-label">{{ app()->getLocale() == 'ar' ? 'كلمة المرور الجديدة' : 'New Password' }}</label>
                                    <div class="input-group input-group-merge">
                                        <input
                                            class="form-control @error('password') is-invalid @enderror"
                                            type="password"
                                            id="password"
                                            name="password"
                                            placeholder="••••••••"
                                        />
                                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                    </div>

                                    @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- حقل تأكيد كلمة المرور --}}
                                <div class="mb-3 col-md-6 form-password-toggle">
                                    <label for="password_confirmation" class="form-label">{{ app()->getLocale() == 'ar' ? 'تأكيد كلمة المرور الجديدة' : 'Confirm New Password' }}</label>
                                    <div class="input-group input-group-merge">
                                        <input
                                            class="form-control"
                                            type="password"
                                            id="password_confirmation"
                                            name="password_confirmation"
                                            placeholder="••••••••"
                                        />
                                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                    </div>
                                </div>
                            </div>

                            {{-- أزرار الحفظ --}}
                            <div class="mt-2">
                                <button type="submit" class="btn btn-primary me-2">{{ app()->getLocale() == 'ar' ? 'حفظ التغييرات' : 'Save changes' }}</button>
                                <button type="reset" class="btn btn-outline-secondary">{{ app()->getLocale() == 'ar' ? 'إلغاء' : 'Cancel' }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
