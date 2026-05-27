<x-app-layout>
    @section('title')
        {{ app()->getLocale() == 'ar' ? 'مسيرات الرواتب - لوحة التحكم' : 'Payroll Management - Dashboard' }}
    @stop

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">{{ app()->getLocale() == 'ar' ? 'الشؤون المالية /' : 'Financials /' }}</span>
            {{ app()->getLocale() == 'ar' ? 'مسيرات الرواتب الشهرية' : 'Monthly Payrolls' }}
        </h4>

        <div class="card">
            <h5 class="card-header text-start">{{ app()->getLocale() == 'ar' ? 'سجل الرواتب المعتمدة' : 'Approved Payroll Records' }}</h5>

            <div class="card-body">
                <div class="d-flex {{ app()->getLocale() == 'ar' ? 'justify-content-start' : 'justify-content-end' }} mb-4">
                    <a href="{{ route('payrolls.create') }}" class="btn btn-primary text-white fw-bold d-flex align-items-center">
                        <i class="bx bx-plus me-1"></i>
                        {{ app()->getLocale() == 'ar' ? 'إضافة مسير راتب' : 'Create Payroll' }}
                    </a>
                </div>

                <form method="GET" action="{{ route('payrolls.index') }}" class="bg-light p-3 rounded mb-2">
                    <div class="row g-3 align-items-end">
                        {{-- 🌟 حقل البحث باسم الموظف بعد تنظيفه وتنسيقه بالملي --}}
                        <div class="col-md-4 text-start">
                            <label for="search_employee" class="form-label small fw-bold text-secondary">{{ app()->getLocale() == 'ar' ? 'بحث باسم الموظف' : 'Search Employee' }}</label>
                            <input type="text" id="search_employee" name="employee_name" class="form-control form-control-sm"
                                   placeholder="{{ app()->getLocale() == 'ar' ? 'اكتب اسم الموظف هنا...' : 'Type employee name...' }}"
                                   value="{{ request('employee_name') }}">
                        </div>

                        <div class="col-md-4 text-start">
                            <label for="filter_month" class="form-label small fw-bold text-secondary">{{ app()->getLocale() == 'ar' ? 'تصفية بالشهر' : 'Filter by Month' }}</label>
                            <select id="filter_month" name="month" class="form-select form-select-sm">
                                <option value="">{{ app()->getLocale() == 'ar' ? '-- كل الشهور --' : '-- All Months --' }}</option>
                                @for($m=1; $m<=12; $m++)
                                    <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                        {{ sprintf('%02d', $m) }} - {{ date('F', mktime(0, 0, 0, $m, 10)) }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div class="col-md-4 text-start">
                            <label for="filter_year" class="form-label small fw-bold text-secondary">{{ app()->getLocale() == 'ar' ? 'السنة' : 'Year' }}</label>
                            <input type="number" id="filter_year" name="year" class="form-control form-control-sm" value="{{ request('year') ?? date('Y') }}"/>
                        </div>

                        {{-- أزرار التحكم مصفوفة بنظافة تامة أسفل الحقول --}}
                        <div class="col-12 d-flex gap-2 {{ app()->getLocale() == 'ar' ? 'justify-content-start' : 'justify-content-end' }} mt-2">
                            <button type="submit" class="btn btn-sm btn-info fw-bold px-3">
                                <i class="bx bx-filter-alt me-1"></i> {{ app()->getLocale() == 'ar' ? 'تصفية' : 'Filter' }}
                            </button>
                            @if(request('employee_name') || request('month') || request('year'))
                                <a href="{{ route('payrolls.index') }}" class="btn btn-sm btn-outline-secondary fw-bold px-3">
                                    <i class="bx bx-refresh me-1"></i> {{ app()->getLocale() == 'ar' ? 'إعادة تعيين' : 'Reset' }}
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-responsive text-nowrap" style="overflow: visible !important;">
                <table class="table table-hover">
                    <thead class="table-light">
                    <tr>
                        <th class="text-start">{{ app()->getLocale() == 'ar' ? 'الموظف' : 'Employee' }}</th>
                        <th class="text-center">{{ app()->getLocale() == 'ar' ? 'الشهر / السنة' : 'Month / Year' }}</th>
                        <th class="text-start">{{ app()->getLocale() == 'ar' ? 'الأساسي' : 'Basic' }}</th>
                        <th class="text-start">{{ app()->getLocale() == 'ar' ? 'البدلات والحوافز' : 'Allowances & Bonuses' }}</th>
                        <th class="text-start">{{ app()->getLocale() == 'ar' ? 'الاستقطاعات والخصم' : 'Deductions & Ins.' }}</th>
                        <th class="text-start">{{ app()->getLocale() == 'ar' ? 'الصافي المستحق' : 'Net Salary' }}</th>
                        <th class="text-center">{{ app()->getLocale() == 'ar' ? 'الحالة' : 'Status' }}</th>
                        <th class="text-center">{{ app()->getLocale() == 'ar' ? 'الإجراءات' : 'Actions' }}</th>
                    </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                    @forelse($payrolls as $payroll)
                        <tr>
                            <td class="text-start">
                                <div class="d-flex align-items-center gap-2">
                                    @php
                                        $photo = $payroll->employee->attachments->where('file_type', 'photo')->first();

                                        $finalImagePath = null;
                                        if ($photo) {
                                            $rawPath = $photo->file_path;

                                            if (!str_starts_with($rawPath, 'employees/')) {
                                                $finalImagePath = 'employees/' . $rawPath;
                                            } else {
                                                $finalImagePath = $rawPath;
                                            }
                                        }
                                        $employeeName = $payroll->employee->name;
                                        if (is_string($employeeName) && is_array(json_decode($employeeName, true))) {
                                            $nameArray = json_decode($employeeName, true);
                                            $currentLocale = app()->getLocale();
                                            $displayName = $nameArray[$currentLocale] ?? ($nameArray['en'] ?? $nameArray['ar']);
                                        } elseif (is_array($employeeName)) {
                                            $displayName = $employeeName[app()->getLocale()] ?? ($employeeName['en'] ?? $employeeName['ar']);
                                        } else {
                                            $displayName = $employeeName;
                                        }
                                    @endphp

                                    <div class="avatar avatar-sm">
                                        @if($finalImagePath && \Illuminate\Support\Facades\Storage::disk('public')->exists($finalImagePath))
                                            <img src="{{ asset('storage/' . $finalImagePath) }}" alt="Avatar" class="rounded-circle" style="object-fit: cover; width: 32px; height: 32px;">
                                        @else
                                            <img src="{{ asset('assets/img/avatars/1.png') }}" alt="Default Avatar" class="rounded-circle" style="object-fit: cover; width: 32px; height: 32px;">
                                        @endif
                                    </div>

                                    <span class="fw-bold text-dark">{{ $displayName }}</span>
                                </div>
                            </td>
                            <td class="text-center fw-semibold">
                                <span class="badge bg-label-secondary px-2 py-1">
                                    {{ sprintf('%02d', $payroll->month) }} / {{ $payroll->year }}
                                </span>
                            </td>

                            <td class="text-start">{{ number_format($payroll->basic_salary, 2) }} EGP</td>

                            <td class="text-start text-success">
                                <i class="bx bx-plus-circle small"></i> {{ number_format($payroll->allowances + $payroll->bonuses, 2) }}
                            </td>

                            <td class="text-start text-danger">
                                <i class="bx bx-minus-circle small"></i> {{ number_format($payroll->deductions + $payroll->insurance_deductions, 2) }}
                            </td>

                            <td class="text-start">
                                <span class="fw-bolder text-indigo-600 fs-6">{{ number_format($payroll->net_salary, 2) }} EGP</span>
                            </td>

                            <td class="text-center">
                                @if($payroll->status == 'paid')
                                    <span class="badge bg-label-success px-3 py-2 rounded">
                                        {{ app()->getLocale() == 'ar' ? 'تم الدفع' : 'Paid' }}
                                    </span>
                                @else
                                    <span class="badge bg-label-warning px-3 py-2 rounded">
                                        {{ app()->getLocale() == 'ar' ? 'قيد الانتظار' : 'Pending' }}
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <div class="btn-group">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" data-bs-boundary="viewport" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded fs-4 text-muted"></i>
                                    </button>
                                    <ul class="dropdown-menu {{ app()->getLocale() == 'ar' ? 'dropdown-menu-start' : 'dropdown-menu-end' }} shadow">
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center" href="{{ route('payrolls.show', $payroll->id) }}">
                                                <i class="bx bx-show {{ app()->getLocale() == 'ar' ? 'ms-2' : 'me-2' }} text-info fs-5"></i>
                                                <span>{{ app()->getLocale() == 'ar' ? 'عرض التفاصيل' : 'View Details' }}</span>
                                            </a>
                                        </li>

                                        @if($payroll->status == 'pending')
                                            <li>
                                                <button type="button" class="dropdown-item d-flex align-items-center text-success"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#payPayrollModal"
                                                        data-payroll-id="{{ $payroll->id }}">
                                                    <i class="bx bx-check-circle {{ app()->getLocale() == 'ar' ? 'ms-2' : 'me-2' }} fs-5"></i>
                                                    <span>{{ app()->getLocale() == 'ar' ? 'تأكيد الدفع' : 'Mark as Paid' }}</span>
                                                </button>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center py-5 text-muted fw-semibold" colspan="8">
                                {{ app()->getLocale() == 'ar' ? 'لا توجد حركات رواتب مسجلة حتى الآن.' : 'No payroll records found.' }}
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-transparent border-top pt-4">
                <div class="w-100">
                    {{ $payrolls->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="payPayrollModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="payPayrollForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">{{ app()->getLocale() == 'ar' ? 'تأكيد عملية صرف الراتب' : 'Confirm Payroll Payment' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-start">
                        <p class="mb-0 fw-semibold text-dark fs-6">
                            {{ app()->getLocale() == 'ar' ? 'هل أنت متأكد من تغيير حالة هذا المسير إلى "تم الدفع" وتأكيد الصرف الفعلي؟' : 'Are you sure you want to change this payroll status to Paid?' }}
                        </p>
                        <input type="hidden" name="status" value="paid">
                    </div>
                    <div class="modal-footer gap-2">
                        <button type="button" class="btn btn-outline-secondary fw-bold" data-bs-dismiss="modal">{{ app()->getLocale() == 'ar' ? 'إلغاء' : 'Cancel' }}</button>
                        <button type="submit" class="btn btn-success fw-bold">{{ app()->getLocale() == 'ar' ? 'تأكيد الصرف' : 'Confirm Payment' }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('payPayrollModal').addEventListener('show.bs.modal', function (event) {
            let button = event.relatedTarget;
            let payrollId = button.getAttribute('data-payroll-id');
            let form = document.getElementById('payPayrollForm');

            let currentLocale = '{{ app()->getLocale() }}';
            form.action = `/${currentLocale}/payrolls/${payrollId}`;
        });
    </script>
</x-app-layout>
