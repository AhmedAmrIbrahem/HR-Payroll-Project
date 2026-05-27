<x-app-layout>
    @section('title')
        {{ trans('main_trans.title') }}
    @stop

    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="text-primary fw-bold mb-1">{{ trans('home.Welcome_1') }} <i class="bx bx-rocket"></i></h5>
                        <p class="mb-0 text-muted">{{ trans('home.Welcome_2') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">

            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <span class="badge bg-label-success p-2 rounded">
                                    <i class="bx bx-user-check fs-3"></i>
                                </span>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1 text-muted">{{trans('home.Active_employees')}}</span>
                        <h3 class="card-title mb-2 fw-bold text-dark">
                            {{\App\Models\Employee::where('status',1)->count()}}
                        </h3>
                        <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i>{{trans('home.on_duty')}}</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <span class="badge bg-label-danger p-2 rounded">
                                    <i class="bx bx-user-x fs-3"></i>
                                </span>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1 text-muted">{{trans('home.Inactive_employees')}}</span>
                        <h3 class="card-title mb-2 fw-bold text-dark">
                            {{\App\Models\Employee::where('status',0)->count()}}
                        </h3>
                        <small class="text-danger fw-semibold"><i class="bx bx-down-arrow-alt"></i>{{trans('home.terminated_resigned')}}</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <span class="badge bg-label-warning p-2 rounded">
                                    <i class="bx bx-envelope fs-3"></i>
                                </span>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1 text-muted">{{trans('home.Customer_messages')}}</span>
                        <h3 class="card-title mb-2 fw-bold text-dark">
                            {{\App\Models\Contact::where('status','pending')->count()}}
                        </h3>
                        <small class="text-muted">{{trans('home.needs_reply')}}</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <span class="badge bg-label-info p-2 rounded">
                                    <i class="bx bx-briefcase fs-3"></i>
                                </span>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1 text-muted">{{trans('home.Applications')}}</span>
                        <h3 class="card-title mb-2 fw-bold text-dark">
                            {{\App\Models\Contact::where('service_type',2)->count()}}
                        </h3>
                        <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i>{{trans('home.this_month')}}</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                    <span class="badge bg-label-info p-2 rounded">
                        <i class="bx bx-user-voice fs-3"></i>
                    </span>
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1 text-muted">{{ trans('home.HR_Consulting') }}</span>
                        <h3 class="card-title mb-2 fw-bold text-dark">
                            {{ \App\Models\Contact::where('service_type', 1)->count() }}
                        </h3>
                        <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> {{ trans('home.this_month') }}</small>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
