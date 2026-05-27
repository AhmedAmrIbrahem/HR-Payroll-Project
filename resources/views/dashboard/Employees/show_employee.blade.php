<x-app-layout>
    @section('title')
        {{ trans('Employee.Employee_Profile') }} - {{ $Employee->name }}
    @stop

    <div class="row">
        <div class="col-xl-4 col-lg-5 col-md-5">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="user-avatar-section">
                        <div class="d-flex align-items-center flex-column">
                            @php
                                $photo = $Employee->attachments->where('file_type', 'photo')->first();
                            @endphp
                            <img class="img-fluid rounded my-4"
                                 src="{{ $photo ? asset('storage/employees/' . $photo->file_path) : asset('assets/img/avatars/1.png') }}"
                                 height="110" width="110" alt="User avatar" style="object-fit: cover" />
                            <div class="user-info text-center">
                                <h4 class="mb-2">{{ $Employee->name }}</h4>
                                <span class="badge bg-label-secondary">{{ $Employee->specializations->name ?? '---' }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-around flex-wrap my-4 py-3">
                        <div class="d-flex align-items-start me-4 mt-3 gap-3">
                            <span class="badge bg-label-primary p-2 rounded"><i class="bx bx-check bx-sm"></i></span>
                            <div>
                                <h5 class="mb-0">{{ number_format($Employee->basic_salary, 2) }}</h5>
                                <span>{{ trans('Employee.Employee_salary') }}</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mt-3 gap-3">
                            <span class="badge bg-label-primary p-2 rounded"><i class="bx bx-customize bx-sm"></i></span>
                            <div>
                                <h5 class="mb-0">{{ $Employee->status == 1 ? trans('Employee.active') : trans('Employee.unactive') }}</h5>
                                <span>{{ trans('Employee.Employee_status') }}</span>
                            </div>
                        </div>
                    </div>
                    <h5 class="pb-2 border-bottom mb-4">{{ trans('Employee.Details') }}</h5>
                    <div class="info-container">
                        <ul class="list-unstyled">
                            <li class="mb-3"><span class="fw-bold me-2">{{ trans('Employee.email') }}:</span> <span>{{ $Employee->email }}</span></li>
                            <li class="mb-3"><span class="fw-bold me-2">{{ trans('Employee.phone') }}:</span> <span>{{ $Employee->phone }}</span></li>
                            <li class="mb-3"><span class="fw-bold me-2">{{ trans('Employee.section_id') }}:</span> <span>{{ $Employee->sections->name ?? '---' }}</span></li>
                            <li class="mb-3"><span class="fw-bold me-2">{{ trans('Employee.workplace_id') }}:</span> <span>{{ $Employee->workplaces->name ?? '---' }}</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7 col-md-7">
            <div class="card mb-4">
                <h5 class="card-header">{{ trans('Employee.Personal_Information') }}</h5>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted mb-1">{{ trans('Employee.national_number') }}</label>
                            <p class="fw-bold">{{ $Employee->national_number }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted mb-1">{{ trans('Employee.age') }}</label>
                            <p class="fw-bold">{{ $Employee->age }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted mb-1">{{ trans('Employee.date_of_birth') }}</label>
                            <p class="fw-bold">{{ $Employee->date_of_birth }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted mb-1">{{ trans('Employee.appointment_date') }}</label>
                            <p class="fw-bold">{{ $Employee->appointment_date }}</p>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="text-muted mb-1">{{ trans('Employee.address') }}</label>
                            <p class="fw-bold">{{ $Employee->address }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h5 class="card-header">{{ trans('Employee.attachments') }}</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-borderless border-bottom">
                        <thead>
                        <tr>
                            <th>{{ trans('Employee.file_type') }}</th>
                            <th>{{ trans('Employee.Employee_actions') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($Employee->attachments as $attachment)
                            <tr>
                                <td>
                                    @if(Str::contains($attachment->file_path, ['.jpg', '.jpeg', '.png']))
                                        <i class="bx bx-image text-primary me-2"></i>
                                    @else
                                        <i class="bx bxs-file-pdf text-danger me-2"></i>
                                    @endif
                                    {{ trans('employee.' . $attachment->file_type) }}
                                </td>
                                <td>
                                    <div class="d-flex">
                                        <a href="{{ asset('storage/employees/' . $attachment->file_path) }}" target="_blank" class="btn btn-sm btn-icon me-2 btn-label-secondary" title="View">
                                            <i class="bx bx-show"></i>
                                        </a>
                                        <a href="{{ asset('storage/employees/' . $attachment->file_path) }}" download class="btn btn-sm btn-icon btn-label-primary" title="Download">
                                            <i class="bx bx-download"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
