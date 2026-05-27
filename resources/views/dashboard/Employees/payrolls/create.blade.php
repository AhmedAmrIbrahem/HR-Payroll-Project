<x-app-layout>
    @section('title')
        {{ app()->getLocale() == 'ar' ? 'إضافة مسير راتب - لوحة التحكم' : 'Create Payroll - Dashboard' }}
    @stop

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">{{ app()->getLocale() == 'ar' ? 'الشؤون المالية /' : 'Financials /' }}</span>
            {{ app()->getLocale() == 'ar' ? 'إضافة مسير راتب جديد' : 'Create New Payroll' }}
        </h4>

        <div class="card">
            <h5 class="card-header text-start">{{ app()->getLocale() == 'ar' ? 'نموذج احتساب راتب موظف مطور' : 'Advanced Employee Payroll Form' }}</h5>

            <div class="card-body">
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible text-start" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                    <form action="{{ route('payrolls.store') }}" method="POST">
                        @csrf

                        <div class="row g-3 mb-4">
                            <div class="col-md-3 text-start">
                                <label for="employee_id" class="form-label fw-semibold">{{ app()->getLocale() == 'ar' ? 'الموظف' : 'Employee' }} <span class="text-danger">*</span></label>
                                <select id="employee_id" name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                                    <option value="">{{ app()->getLocale() == 'ar' ? '-- اختر الموظف --' : '-- Select Employee --' }}</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>{{ $employee->name }}</option>
                                    @endforeach
                                </select>
                                @error('employee_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-3 text-start">
                                <label for="month" class="form-label fw-semibold">{{ app()->getLocale() == 'ar' ? 'عن شهر' : 'For Month' }} <span class="text-danger">*</span></label>
                                <select id="month" name="month" class="form-select @error('month') is-invalid @enderror" required>
                                    @for($m=1; $m<=12; $m++)
                                        <option value="{{ $m }}" {{ (old('month') ?? date('n')) == $m ? 'selected' : '' }}>
                                            {{ sprintf('%02d', $m) }} - {{ date('F', mktime(0, 0, 0, $m, 10)) }}
                                        </option>
                                    @endfor
                                </select>
                                @error('month') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-3 text-start">
                                <label for="year" class="form-label fw-semibold">{{ app()->getLocale() == 'ar' ? 'السنة' : 'Year' }} <span class="text-danger">*</span></label>
                                <input type="number" id="year" name="year" class="form-control @error('year') is-invalid @enderror" value="{{ old('year') ?? date('Y') }}" min="2026" required />
                                @error('year') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-3 text-start">
                                <label for="basic_salary" class="form-label fw-semibold text-primary">{{ app()->getLocale() == 'ar' ? 'الراتب الأساسي (EGP)' : 'Basic Salary (EGP)' }}</label>
                                <input type="text" id="basic_salary" class="form-control bg-light fw-bold text-dark text-center" value="0.00" readonly />
                            </div>
                        </div>

                        <h6 class="fw-bold my-3 text-info"><i class="bx bx-plus-circle me-1"></i> {{ app()->getLocale() == 'ar' ? 'العوائد المستحقة والإضافية' : 'Allowances & Overtime' }}</h6>
                        <hr class="mt-0 mb-3">

                        <div class="row g-3 mb-4">
                            <div class="col-md-3 text-start">
                                <label for="overtime_hours" class="form-label fw-semibold text-info">{{ app()->getLocale() == 'ar' ? 'ساعات الإضافي (ساعة ونصف)' : 'Overtime Hours (1.5x)' }}</label>
                                <input type="number" step="0.5" id="overtime_hours" name="overtime_hours" class="form-control calc-trigger text-center" value="{{ old('overtime_hours') ?? '0' }}" min="0" />
                            </div>
                            <div class="col-md-3 text-start">
                                <label class="form-label fw-semibold text-muted">{{ app()->getLocale() == 'ar' ? 'حسبة الأوفر تايم ماليًا' : 'Overtime Cash' }}</label>
                                <input type="text" id="overtime_amount" class="form-control bg-light text-secondary fw-bold text-center" value="0.00" readonly />
                            </div>

                            <div class="col-md-3 text-start">
                                <label for="double_days" class="form-label fw-semibold text-info">{{ app()->getLocale() == 'ar' ? 'أيام الدبل (يوم تعويض)' : 'Double Days (1x)' }}</label>
                                <input type="number" step="1" id="double_days" name="double_days" class="form-control calc-trigger text-center" value="{{ old('double_days') ?? '0' }}" min="0" />
                            </div>
                            <div class="col-md-3 text-start">
                                <label class="form-label fw-semibold text-muted">{{ app()->getLocale() == 'ar' ? 'حسبة أيام الدبل ماليًا' : 'Double Days Cash' }}</label>
                                <input type="text" id="double_days_amount" class="form-control bg-light text-secondary fw-bold text-center" value="0.00" readonly />
                            </div>

                            <div class="col-md-6 text-start">
                                <label for="allowances" class="form-label fw-semibold text-success">{{ app()->getLocale() == 'ar' ? 'البدلات الأخرى (+ EGP)' : 'Other Allowances (+ EGP)' }}</label>
                                <input type="number" step="0.01" id="allowances" name="allowances" class="form-control calc-trigger" value="{{ old('allowances') ?? '0.00' }}" min="0" />
                            </div>
                            <div class="col-md-6 text-start">
                                <label for="bonuses" class="form-label fw-semibold text-success">{{ app()->getLocale() == 'ar' ? 'المكافآت والجوائز (+ EGP)' : 'Bonuses (+ EGP)' }}</label>
                                <input type="number" step="0.01" id="bonuses" name="bonuses" class="form-control calc-trigger" value="{{ old('bonuses') ?? '0.00' }}" min="0" />
                            </div>
                        </div>

                        <h6 class="fw-bold my-3 text-danger"><i class="bx bx-minus-circle me-1"></i> {{ app()->getLocale() == 'ar' ? 'الاستقطاعات والخصومات' : 'Deductions & Insurances' }}</h6>
                        <hr class="mt-0 mb-3">

                        <div class="row g-3 mb-4">
                            <div class="col-md-6 text-start">
                                <label for="deductions" class="form-label fw-semibold text-danger">{{ app()->getLocale() == 'ar' ? 'الخصومات والجزاءات (- EGP)' : 'Deductions (- EGP)' }}</label>
                                <input type="number" step="0.01" id="deductions" name="deductions" class="form-control calc-trigger" value="{{ old('deductions') ?? '0.00' }}" min="0" />
                            </div>
                            <div class="col-md-6 text-start">
                                <label for="insurance_deductions" class="form-label fw-semibold text-danger">{{ app()->getLocale() == 'ar' ? 'التأمينات والضرائب المستقطعة (- EGP)' : 'Insurance & Tax (- EGP)' }}</label>
                                <input type="number" step="0.01" id="insurance_deductions" name="insurance_deductions" class="form-control calc-trigger" value="{{ old('insurance_deductions') ?? '0.00' }}" min="0" />
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="row g-3">
                            <div class="col-md-12 text-start">
                                <label for="net_salary" class="form-label fw-bold text-primary fs-5 mb-2 d-block">{{ app()->getLocale() == 'ar' ? 'إجمالي الصافي المستحق النهائي للشخص' : 'Total Net Salary Due' }}</label>
                                <input type="text" id="net_salary" class="form-control bg-label-primary fw-bolder fs-3 text-primary text-center py-3" value="0.00" readonly style="letter-spacing: 1px;" />
                            </div>

                            <div class="col-md-12 text-start mt-4">
                                <label for="notes" class="form-label fw-semibold text-secondary">{{ app()->getLocale() == 'ar' ? 'ملاحظات وتفاصيل المسير الإضافية' : 'Payroll Notes & Remarks' }}</label>
                                <textarea id="notes" name="notes" class="form-control" rows="3" placeholder="{{ app()->getLocale() == 'ar' ? 'اكتب هنا تفاصيل ومبررات الحسبة (مثال: سبب الخصم أو تفاصيل المكافأة)...' : 'Enter details or reasons for deductions/bonuses...' }}">{{ old('notes') }}</textarea>
                                @error('notes') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mt-4 d-flex gap-2 {{ app()->getLocale() == 'ar' ? 'justify-content-start' : 'justify-content-end' }}">
                            <button type="submit" class="btn btn-primary fw-bold px-4 d-flex align-items-center justify-content-center">
                                <i class="bx bx-save me-1"></i> {{ app()->getLocale() == 'ar' ? 'اعتماد وحفظ المسير' : 'Approve & Save' }}
                            </button>
                            <a href="{{ route('payrolls.index') }}" class="btn btn-outline-secondary fw-bold px-4">
                                {{ app()->getLocale() == 'ar' ? 'إلغاء' : 'Cancel' }}
                            </a>
                        </div>
                    </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {

            function calculateNetSalary() {
                let basic = parseFloat($('#basic_salary').val()) || 0;

                // 1. حساب قيمة الساعات الإضافية
                let hourlyRate = (basic / 30) / 8;
                let overtimeHours = parseFloat($('#overtime_hours').val()) || 0;
                let totalOvertimeAmount = overtimeHours * (hourlyRate * 1.5);

                // حقن قيمة الأوفر تايم المالية في الحقل المخصص للقراءة فقط
                $('#overtime_amount').val(totalOvertimeAmount.toFixed(2));

                // 2. حساب قيمة أيام الدبل (يوم تعويض مالي واحد)
                let dailyRate = basic / 30;
                let doubleDays = parseFloat($('#double_days').val()) || 0;
                let totalDoubleDaysAmount = doubleDays * dailyRate;

                // حقن قيمة أيام الدبل المالية في الحقل المخصص للقراءة فقط
                $('#double_days_amount').val(totalDoubleDaysAmount.toFixed(2));

                // المدخلات الأخرى
                let allowances = parseFloat($('#allowances').val()) || 0;
                let bonuses = parseFloat($('#bonuses').val()) || 0;
                let deductions = parseFloat($('#deductions').val()) || 0;
                let insurance = parseFloat($('#insurance_deductions').val()) || 0;

                // 🧮 المعادلة الكلية الشاملة والمحدثة
                let net = (basic + totalOvertimeAmount + totalDoubleDaysAmount + allowances + bonuses) - (deductions + insurance);

                $('#net_salary').val(net.toFixed(2));
            }

            // سحب الراتب الأساسي عبر الأجاكس عند اختيار موظف
            $('#employee_id').change(function() {
                let employeeId = $(this).val();
                if(employeeId) {
                    $.ajax({
                        url: '/payrolls/get-salary/' + employeeId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $('#basic_salary').val(data.basic_salary);
                            calculateNetSalary();
                        },
                        error: function() {
                            $('#basic_salary').val('0.00');
                            calculateNetSalary();
                        }
                    });
                } else {
                    $('#basic_salary').val('0.00');
                    $('#overtime_amount').val('0.00');
                    $('#double_days_amount').val('0.00');
                    $('#net_salary').val('0.00');
                }
            });

            // تحديث الصافي والكسور لايف بمجرد الكتابة
            $('.calc-trigger').on('input change', function() {
                calculateNetSalary();
            });
        });
    </script>
</x-app-layout>
