<x-app-layout>
    @section('title')
        {{ app()->getLocale() == 'ar' ? 'تفاصيل الرسالة' : 'Message Details' }}
    @stop
    <div class="card">
        <div class="card-body">
            <div class="container-xxl flex-grow-1 container-p-y">
                {{-- رأس الصفحة --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold py-3 mb-0">
                        <span class="text-muted fw-light">{{ app()->getLocale() == 'ar' ? 'رسائل العملاء /' : 'Messages /' }}</span>
                        {{ app()->getLocale() == 'ar' ? 'تفاصيل الرسالة والرد' : 'Message Details & Reply' }}
                    </h4>
                    <a href="{{ route('contacts.index') }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back me-1"></i> {{ app()->getLocale() == 'ar' ? 'عودة للجدول' : 'Back to Table' }}
                    </a>
                </div>

                <div class="row">
                    {{-- العمود الأول: بيانات العميل المرسل --}}
                    <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0 mb-4">
                        <div class="card font-bold shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-center flex-column mb-4">
                                    {{-- أيقونة تعبيرية للمستخدم --}}
                                    <div class="avatar avatar-xl mb-3">
                                        <span class="avatar-initial rounded-circle bg-label-primary"><i class="bx bx-user fs-3"></i></span>
                                    </div>
                                    <h4 class="mb-2 text-center">{{ $message->name }}</h4>

                                    {{-- بادج الخدمة --}}
                                    @if($message->service_type == 1)
                                        <span class="badge bg-label-primary px-3 py-2 rounded">{{ app()->getLocale() == 'ar' ? 'استشارات HR' : 'HR Consulting' }}</span>
                                    @else
                                        <span class="badge bg-label-purple px-3 py-2 rounded" style="background-color: rgba(144, 91, 236, 0.16); color: rgb(144, 91, 236);">{{ app()->getLocale() == 'ar' ? 'خدمات توظيف' : 'Recruitment' }}</span>
                                    @endif
                                </div>

                                <p class="small text-uppercase text-muted border-b pb-2 mb-3">{{ app()->getLocale() == 'ar' ? 'معلومات الاتصال' : 'Contact Details' }}</p>

                                <div class="info-container text-start">
                                    <ul class="list-unstyled space-y-3">
                                        <li class="mb-3">
                                            <span class="fw-bold text-dark me-2">{{ app()->getLocale() == 'ar' ? 'البريد الإلكتروني:' : 'Email:' }}</span>
                                            <span class="text-muted block mt-1 text-break">{{ $message->email }}</span>
                                        </li>
                                        <li class="mb-3">
                                            <span class="fw-bold text-dark me-2">{{ app()->getLocale() == 'ar' ? 'رقم الهاتف:' : 'Phone Number:' }}</span>
                                            <span class="text-muted block mt-1" style="direction: ltr; text-align: right;">{{ $message->phone }}</span>
                                        </li>
                                        <li class="mb-3">
                                            <span class="fw-bold text-dark me-2">{{ app()->getLocale() == 'ar' ? 'تاريخ الإرسال:' : 'Sent At:' }}</span>
                                            <span class="text-muted block mt-1">{{ $message->created_at->format('Y-m-d H:i') }}</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- العمود الثاني: نص الرسالة وفورم الرد --}}
                    <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1 mb-4">
                        <div class="card mb-4 shadow-sm">
                            <h5 class="card-header fw-bold border-bottom py-3">{{ app()->getLocale() == 'ar' ? 'نص استفسار العميل' : 'Client Inquiry' }}</h5>
                            <div class="card-body pt-4">
                                {{-- محتوى الرسالة الواردة --}}
                                <div class="p-4 rounded mb-4 text-dark bg-neutral-100" style="background-color: #f5f5f9; border-right: 4px solid #696cff; white-space: pre-line; line-height: 1.6;">
                                    {{ $message->message }}
                                </div>

                                {{-- إذا كانت الرسالة جديدة (pending) -> اعرض فورم الرد --}}
                                @if($message->status == 'pending')
                                    <h5 class="fw-bold mt-4 mb-3 text-primary border-bottom pb-2">
                                        <i class="bx bx-reply me-1"></i> {{ app()->getLocale() == 'ar' ? 'إرسال رد رسمي للعميل' : 'Send Official Reply' }}
                                    </h5>

                                    <form action="{{ route('contacts.update', $message->id) }}" method="POST" class="mt-2">
                                        @csrf
                                        @method('PUT')

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold mb-2" for="reply-textarea">
                                                {{ app()->getLocale() == 'ar' ? 'نص الرد (سيتم حفظه في النظام وشحنه لإيميل العميل):' : 'Reply Message (Will be saved and emailed to the client):' }}
                                            </label>
                                            <textarea name="reply" id="reply-textarea" rows="6" class="form-control"
                                                      placeholder="{{ app()->getLocale() == 'ar' ? 'اكتب ردك الاحترافي والوافي هنا...' : 'Write your professional reply here...' }}" required>{{ old('reply') }}</textarea>
                                            @error('reply')
                                            <div class="text-danger small mt-1 fw-semibold">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="text-end">
                                            <button type="submit" class="btn btn-primary px-4 py-2">
                                                <i class="bx bx-send me-1"></i> {{ app()->getLocale() == 'ar' ? 'حفظ وإرسال الرد' : 'Save & Send Reply' }}
                                            </button>
                                        </div>
                                    </form>
                                @else
                                    {{-- إذا تم الرد مسبقاً -> اعرض الرد المحفوظ --}}
                                    <h5 class="fw-bold mt-4 mb-3 text-success border-bottom pb-2">
                                        <i class="bx bx-check-circle me-1"></i> {{ app()->getLocale() == 'ar' ? 'الرد الذي تم إرساله مسبقاً' : 'Sent Reply Details' }}
                                    </h5>
                                    <div class="p-4 rounded text-success bg-label-success" style="white-space: pre-line; line-height: 1.6;">
                                        {{ $message->reply }}
                                    </div>
                                    <div class="text-muted small mt-2 fw-semibold">
                                        <i class="bx bx-info-circle me-1"></i> {{ app()->getLocale() == 'ar' ? 'هذه الرسالة مقفلة ومجاب عليها.' : 'This message has been replied to and resolved.' }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
