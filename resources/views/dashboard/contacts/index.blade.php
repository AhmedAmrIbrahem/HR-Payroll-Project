<x-app-layout>
    @section('title')
        {{ trans('main_trans.title') }}
    @stop

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">{{ app()->getLocale() == 'ar' ? 'التواصل والدعم /' : 'Contact & Support /' }}</span>
            {{ app()->getLocale() == 'ar' ? 'رسائل تواصل معنا' : 'Contact Messages' }}
        </h4>

        <div class="card">
            <h5 class="card-header">{{ app()->getLocale() == 'ar' ? 'جدول الرسائل الواردة' : 'Incoming Messages Table' }}</h5>

            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead class="table-light">
                    <tr>
                        <th class="text-start" style="width: 20%">{{ app()->getLocale() == 'ar' ? 'الاسم' : 'Name' }}</th>
                        <th class="text-start" style="width: 30%">{{ app()->getLocale() == 'ar' ? 'البريد والاتصال' : 'Email & Phone' }}</th>
                        <th class="text-center" style="width: 15%">{{ app()->getLocale() == 'ar' ? 'الخدمة المطلوبة' : 'Service Type' }}</th>
                        <th class="text-center" style="width: 15%">{{ app()->getLocale() == 'ar' ? 'الحالة' : 'Status' }}</th>
                        <th class="text-center" style="width: 10%">{{ app()->getLocale() == 'ar' ? 'التاريخ' : 'Date' }}</th>
                        <th class="text-center" style="width: 10%">{{ app()->getLocale() == 'ar' ? 'الإجراءات' : 'Actions' }}</th>
                    </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                    @forelse($messages as $message)
                        <tr>
                            <td class="text-start">
                                <strong>{{ $message->name }}</strong>
                            </td>

                            <td class="text-start">
                                <div class="d-flex flex-column">
                                    <span class="text-dark fw-semibold">{{ $message->email }}</span>
                                    <small class="text-muted text-start" style="direction: ltr;">{{ $message->phone }}</small>
                                </div>
                            </td>

                            <td class="text-center">
                                @if($message->service_type == 1)
                                    <span class="badge bg-label-primary font-semibold px-3 py-2 rounded">
                                            {{ app()->getLocale() == 'ar' ? 'استشارات HR' : 'HR Consulting' }}
                                        </span>
                                @else
                                    <span class="badge bg-label-purple font-semibold px-3 py-2 rounded" style="background-color: rgba(144, 91, 236, 0.16); color: rgb(144, 91, 236);">
                                            {{ app()->getLocale() == 'ar' ? 'خدمات توظيف' : 'Recruitment' }}
                                        </span>
                                @endif
                            </td>

                            <td class="text-center">
                                @if($message->status == 'pending')
                                    <span class="badge bg-label-warning font-semibold px-3 py-2 rounded">
                                            {{ app()->getLocale() == 'ar' ? 'قيد الانتظار' : 'Pending' }}
                                        </span>
                                @else
                                    <span class="badge bg-label-success font-semibold px-3 py-2 rounded">
                                            {{ app()->getLocale() == 'ar' ? 'تم الرد' : 'Replied' }}
                                        </span>
                                @endif
                            </td>

                            <td class="text-center text-muted">
                                {{ $message->created_at->format('Y-m-d') }}
                            </td>

                            <td class="text-center">
                                <a href="{{ route('contacts.show', $message->id) }}"
                                   class="btn btn-sm btn-icon btn-text-secondary rounded-pill hover:bg-gray-100"
                                   title="{{ app()->getLocale() == 'ar' ? 'عرض والرد' : 'View & Reply' }}"
                                   style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; color: #696cff;">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-5 text-center text-muted fw-semibold">
                                {{ app()->getLocale() == 'ar' ? 'لا توجد رسائل واردة حتى الآن.' : 'No messages found.' }}
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 bg-transparent border-top pt-4">
                <div class="text-muted small">
                    {{ $messages->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
