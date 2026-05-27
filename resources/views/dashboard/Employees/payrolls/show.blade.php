<x-app-layout>
    @section('title')
        {{ app()->getLocale() == 'ar' ? 'تفاصيل مسير الراتب - لوحة التحكم' : 'Payroll Details - Dashboard' }}
    @stop

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h4 class="fw-bold py-3 mb-0">
                <span class="text-muted fw-light">{{ app()->getLocale() == 'ar' ? 'الشؤون المالية /' : 'Financials /' }}</span>
                {{ app()->getLocale() == 'ar' ? 'تفاصيل قسيمة الراتب' : 'Payslip Details' }}
            </h4>
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-label-secondary fw-bold px-3">
                    <i class="bx bx-printer me-1"></i> {{ app()->getLocale() == 'ar' ? 'طباعة القسيمة' : 'Print Payslip' }}
                </button>
                <a href="{{ route('payrolls.index') }}" class="btn btn-outline-secondary fw-bold px-3">
                    <i class="bx bx-arrow-back me-1"></i> {{ app()->getLocale() == 'ar' ? 'رجوع للمسيرات' : 'Back to List' }}
                </a>
            </div>
        </div>

        <div class="card invoice-preview-card">
            <div class="card-body">
                <div class="d-flex justify-content-between flex-xl-row flex-md-column flex-sm-row flex-column p-sm-3 p-0">
                    <div class="mb-xl-0 mb-4 text-start">
                        <div class="d-flex svg-illustration mb-3 gap-2 align-items-center">
                            <span class="app-brand-text demo text-body fw-bolder fs-4 text-uppercase">
                                {{ app()->getLocale() == 'ar' ? 'نظام إدارة الموارد البشرية' : 'HRM SYSTEM' }}
                            </span>
                        </div>
                        <p class="mb-1">{{ app()->getLocale() == 'ar' ? 'المنصورة، مصر' : 'Mansoura, Egypt' }}</p>
                        <p class="mb-0">support@company.com</p>
                    </div>
                    <div class="text-xl-end text-md-start text-sm-end text-start">
                        <h4 class="fw-bold text-primary mb-2">#PAY-{{ sprintf('%05d', $payroll->id) }}</h4>
                        <div class="mb-2">
                            <span class="fw-semibold">{{ app()->getLocale() == 'ar' ? 'عن شهر:' : 'For Month:' }}</span>
                            <span class="badge bg-label-info fs-6 fw-bold px-3 py-1">
                                {{ sprintf('%02d', $payroll->month) }} - {{ date('F', mktime(0, 0, 0, $payroll->month, 10)) }} {{ $payroll->year }}
                            </span>
                        </div>
                        <div>
                            <span class="fw-semibold">{{ app()->getLocale() == 'ar' ? 'حالة السداد:' : 'Status:' }}</span>
                            @if($payroll->status == 'paid')
                                <span class="badge bg-label-success fw-bold">{{ app()->getLocale() == 'ar' ? 'مدفوع' : 'Paid' }}</span>
                            @else
                                <span class="badge bg-label-warning fw-bold">{{ app()->getLocale() == 'ar' ? 'قيد الانتظار' : 'Pending' }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-0">

            <div class="card-body">
                <div class="row p-sm-3 p-0 text-start">
                    <div class="col-xl-6 col-md-12 col-sm-5 col-12 mb-xl-0 mb-4">
                        <h6 class="pb-2 fw-bold text-secondary text-uppercase"><i class="bx bx-user me-1"></i> {{ app()->getLocale() == 'ar' ? 'بيانات الموظف:' : 'Employee Details:' }}</h6>

                        @php
                            // 🌟 فك الاسم الذكي لمنع ظهور أقواس الـ JSON في تفاصيل العرض والطباعة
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

                        <h5 class="fw-bold mb-1 text-dark">{{ $displayName }}</h5>
                        <p class="mb-1">{{ app()->getLocale() == 'ar' ? 'الوظيفة / القسم:' : 'Position/Dept:' }} <span class="fw-semibold">{{ $payroll->employee->specializations->name ?? 'N/A' }}</span></p>
                        <p class="mb-1">{{ app()->getLocale() == 'ar' ? 'البريد الإلكتروني:' : 'Email:' }} {{ $payroll->employee->email ?? 'N/A' }}</p>
                    </div>
                    <div class="col-xl-6 col-md-12 col-sm-7 col-12 text-xl-end text-md-start">
                        <h6 class="pb-2 fw-bold text-secondary text-uppercase"><i class="bx bx-calendar me-1"></i> {{ app()->getLocale() == 'ar' ? 'تواريخ المسير:' : 'Payroll Dates:' }}</h6>
                        <table>
                            <tbody>
                            <tr>
                                <td class="pe-3 fw-semibold text-start">{{ app()->getLocale() == 'ar' ? 'تاريخ الاحتساب:' : 'Created At:' }}</td>
                                <td>{{ $payroll->created_at->format('Y-m-d') }}</td>
                            </tr>
                            @if($payroll->paid_at)
                                <tr>
                                    <td class="pe-3 fw-semibold text-start">{{ app()->getLocale() == 'ar' ? 'تاريخ الصرف الفعلي:' : 'Paid At:' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($payroll->paid_at)->format('Y-m-d') }}</td>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table border-top m-0 table-striped">
                    <thead class="table-light">
                    <tr>
                        <th class="text-start fw-bold text-dark">{{ app()->getLocale() == 'ar' ? 'بند الراتب / البيان' : 'Salary Item / Description' }}</th>
                        <th class="text-center fw-bold text-dark">{{ app()->getLocale() == 'ar' ? 'الكمية / المدخل' : 'Qty / Input' }}</th>
                        <th class="text-center fw-bold text-success">{{ app()->getLocale() == 'ar' ? 'مستحقات وإضافات (+)' : 'Allowances (+)' }}</th>
                        <th class="text-center fw-bold text-danger">{{ app()->getLocale() == 'ar' ? 'استقطاعات وخصوم (-)' : 'Deductions (-)' }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td class="text-nowrap fw-bold text-start">{{ app()->getLocale() == 'ar' ? 'الراتب الأساسي الثابت' : 'Fixed Basic Salary' }}</td>
                        <td class="text-center text-muted">30 {{ app()->getLocale() == 'ar' ? 'يوم' : 'Days' }}</td>
                        <td class="text-center text-success fw-bold">{{ number_format($payroll->basic_salary, 2) }} EGP</td>
                        <td class="text-center text-muted">-</td>
                    </tr>

                    @if($payroll->overtime_hours > 0)
                        @php
                            $hourlyRate = ($payroll->basic_salary / 30) / 8;
                            $overtimeAmount = $payroll->overtime_hours * ($hourlyRate * 1.5);
                        @endphp
                        <tr>
                            <td class="text-nowrap text-start">
                                <span class="fw-semibold text-dark">{{ app()->getLocale() == 'ar' ? 'ساعات العمل الإضافية' : 'Overtime Work Hours' }}</span>
                                <small class="text-muted d-block">{{ app()->getLocale() == 'ar' ? 'احساب الساعة بـ (1.5)' : 'Calculated at 1.5x' }}</small>
                            </td>
                            <td class="text-center fw-semibold text-info">{{ $payroll->overtime_hours }} {{ app()->getLocale() == 'ar' ? 'ساعة' : 'Hrs' }}</td>
                            <td class="text-center text-success fw-bold">{{ number_format($overtimeAmount, 2) }} EGP</td>
                            <td class="text-center text-muted">-</td>
                        </tr>
                    @endif

                    @if($payroll->double_days > 0)
                        @php
                            $dailyRate = $payroll->basic_salary / 30;
                            $doubleDaysAmount = $payroll->double_days * $dailyRate;
                        @endphp
                        <tr>
                            <td class="text-nowrap text-start">
                                <span class="fw-semibold text-dark">{{ app()->getLocale() == 'ar' ? 'أيام الدبل (العمل في الإجازات)' : 'Double Days (Holiday Work)' }}</span>
                                <small class="text-muted d-block">{{ app()->getLocale() == 'ar' ? 'تعويض نقدي إضافي (1x)' : 'Extra Compensation (1x)' }}</small>
                            </td>
                            <td class="text-center fw-semibold text-info">{{ $payroll->double_days }} {{ app()->getLocale() == 'ar' ? 'يوم' : 'Days' }}</td>
                            <td class="text-center text-success fw-bold">{{ number_format($doubleDaysAmount, 2) }} EGP</td>
                            <td class="text-center text-muted">-</td>
                        </tr>
                    @endif

                    @if($payroll->allowances > 0)
                        <tr>
                            <td class="text-nowrap text-start">{{ app()->getLocale() == 'ar' ? 'البدلات الأخرى والمواصلات' : 'Other Allowances & Transport' }}</td>
                            <td class="text-center text-muted">-</td>
                            <td class="text-center text-success fw-bold">{{ number_format($payroll->allowances, 2) }} EGP</td>
                            <td class="text-center text-muted">-</td>
                        </tr>
                    @endif

                    @if($payroll->bonuses > 0)
                        <tr>
                            <td class="text-nowrap text-start fw-semibold text-success">{{ app()->getLocale() == 'ar' ? 'المكافآت والحوافز الاستثنائية' : 'Bonuses & Incentives' }}</td>
                            <td class="text-center text-muted">-</td>
                            <td class="text-center text-success fw-bold">{{ number_format($payroll->bonuses, 2) }} EGP</td>
                            <td class="text-center text-muted">-</td>
                        </tr>
                    @endif

                    @if($payroll->deductions > 0)
                        <tr>
                            <td class="text-nowrap text-start fw-semibold text-danger">{{ app()->getLocale() == 'ar' ? 'الخصومات والجزاءات الإدارية' : 'Deductions & Penalties' }}</td>
                            <td class="text-center text-muted">-</td>
                            <td class="text-center text-muted">-</td>
                            <td class="text-center text-danger fw-bold">{{ number_format($payroll->deductions, 2) }} EGP</td>
                        </tr>
                    @endif

                    @if($payroll->insurance_deductions > 0)
                        <tr>
                            <td class="text-nowrap text-start">{{ app()->getLocale() == 'ar' ? 'التأمينات الاجتماعية والضرائب المستقطعة' : 'Insurance & Social Taxes' }}</td>
                            <td class="text-center text-muted">-</td>
                            <td class="text-center text-muted">-</td>
                            <td class="text-center text-danger fw-bold">{{ number_format($payroll->insurance_deductions, 2) }} EGP</td>
                        </tr>
                    @endif
                    </tbody>
                </table>
            </div>

            <div class="card-body text-start">
                <div class="row flex-md-row flex-column-reverse g-3">
                    <div class="col-md-6 mt-md-0 mt-3">
                        <div class="bg-light p-3 rounded d-flex flex-column gap-3" style="min-height: 110px;">
                            <div>
                                <h6 class="fw-bold text-secondary mb-2"><i class="bx bx-comment-detail me-1"></i> {{ app()->getLocale() == 'ar' ? 'ملاحظات المسير:' : 'Notes / Remarks:' }}</h6>
                                <p class="mb-0 text-dark" style="white-space: pre-line; line-height: 1.5;">
                                    {{ $payroll->notes ? $payroll->notes : (app()->getLocale() == 'ar' ? 'لا توجد ملاحظات إضافية مسجلة على هذا المسير.' : 'No additional notes registered.') }}
                                </p>
                            </div>

                            {{-- 🌟 بوكس معاينة السند القديم الجديد كلياً: بيظهر على الشاشة فقط بعد الصرف الفعلي --}}
                            @if($payroll->status == 'paid' && $payroll->payment_proof && $payroll->payment_proof !== 'null')
                                <div class="border-top pt-2 mt-1 dynamic-proof-container">
                                    <h6 class="fw-bold text-success mb-2">
                                        <i class="bx bx-receipt me-1"></i> {{ app()->getLocale() == 'ar' ? 'مرفق إثبات الصرف (السند):' : 'Payment Proof Receipt:' }}
                                    </h6>

                                    @php
                                        $extension = pathinfo($payroll->payment_proof, PATHINFO_EXTENSION);
                                    @endphp

                                    @if(in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $payroll->payment_proof) }}"
                                                 alt="Payment Proof"
                                                 class="img-thumbnail img-fluid rounded"
                                                 style="max-height: 120px; object-fit: contain; background: #fff;">
                                        </div>
                                    @endif

                                    <a href="{{ asset('storage/' . $payroll->payment_proof) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-label-success fw-bold d-inline-flex align-items-center">
                                        <i class="bx bx-link-external me-1"></i>
                                        {{ app()->getLocale() == 'ar' ? 'فتح السند في نافذة جديدة' : 'Open Receipt in New Tab' }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6 text-xl-end text-md-start">
                        <div class="d-flex flex-column align-items-md-end align-items-start">
                            <div class="invoice-calculations w-100 style-calculations">
                                <div class="d-flex justify-content-between mb-2 border-bottom pb-2">
                                    <span class="w-px-150 fw-semibold text-dark">{{ app()->getLocale() == 'ar' ? 'إجمالي المضاف:' : 'Total Earnings:' }}</span>
                                    <span class="fw-bold text-success">
                                        +{{ number_format($payroll->basic_salary + ($overtimeAmount ?? 0) + ($doubleDaysAmount ?? 0) + $payroll->allowances + $payroll->bonuses, 2) }} EGP
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                                    <span class="w-px-150 fw-semibold text-dark">{{ app()->getLocale() == 'ar' ? 'إجمالي المستقطعات:' : 'Total Deductions:' }}</span>
                                    <span class="fw-bold text-danger">
                                        -{{ number_format($payroll->deductions + $payroll->insurance_deductions, 2) }} EGP
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between p-2 rounded bg-label-primary">
                                    <span class="w-px-150 fw-bolder fs-5 text-primary align-self-center">{{ app()->getLocale() == 'ar' ? 'الصافي النهائي المستحق:' : 'Net Salary Due:' }}</span>
                                    <span class="fw-bolder fs-4 text-primary">{{ number_format($payroll->net_salary, 2) }} EGP</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            /* 📄 1. تحديد مقاس الورق A5 بالعرض وتعيين هوامش خفيفة ومتزنة للطباعة الفاخرة */
            @page {
                size: A5 landscape;
                margin: 4mm 6mm !important;
            }

            /* 2. إخفاء كل عناصر لوحة التحكم الخارجية لتنظيف الورقة تماماً */
            .layout-navbar,
            .layout-menu-toggle,
            .footer,
            .btn,
            #layout-menu,
            .content-footer,
            .py-3,
            .content-backdrop,
            .toast,
            toast-container,
            [id*="toastr"] {
                display: none !important;
            }

            /* 3. تدمير الـ Height والـ Min-Height الإجباري لمنع ظهور أي صفحات بيضاء أولى */
            html, body, .layout-wrapper, .layout-container, .layout-page, .content-wrapper, .container-xxl {
                height: auto !important;
                min-height: auto !important;
                overflow: visible !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
            }

            /* 4. كبس وضغط تصميم الكارت وتصفير الهوامش الخارجية لتوفير مساحة عمودية */
            .card, .invoice-preview-card {
                box-shadow: none !important;
                border: none !important;
                background: transparent !important;
                margin: 0 !important;
                padding: 0 !important;
                page-break-before: avoid !important;
                break-before: avoid !important;
            }

            .card-body {
                padding: 2px 0 !important;
                margin: 0 !important;
            }

            body {
                color: #000 !important;
                font-size: 11px !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            /* 5. هندسة الحسابات والملاحظات جنب بعض في سطر واحد بدون كسر الصفحة للأسفل */
            .row {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                justify-content: space-between !important;
                width: 100% !important;
                margin-top: 6px !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            .col-md-6 {
                width: 49% !important;
                display: inline-block !important;
                float: right !important;
            }

            /* 6. كبس وتضييق الجدول ليستوعب مقاس العرض المحدود */
            .table {
                width: 100% !important;
                margin-top: 4px !important;
                margin-bottom: 4px !important;
            }

            .table th, .table td {
                padding: 4px 6px !important;
                font-size: 11px !important;
            }

            hr, .my-0 {
                display: none !important;
            }

            .mb-4, .mb-3, .pb-2 {
                margin-bottom: 2px !important;
                padding-bottom: 0 !important;
            }

            .bg-light {
                background-color: #f5f5f9 !important;
                min-height: auto !important;
                padding: 6px !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            /* 🌟 إخفاء بوكس صورة السند المرفوع من الطباعة لتوحيد الصفحة الواحدة وعدم ترحيل البيانات */
            .dynamic-proof-container {
                display: none !important;
            }
        }

        /* الاستايل القياسي لشاشة العرض */
        .style-calculations {
            max-width: 350px;
            display: inline-block;
            width: 100%;
        }
        @media (max-width: 768px) {
            .style-calculations {
                max-width: 100%;
            }
        }
    </style>
</x-app-layout>
