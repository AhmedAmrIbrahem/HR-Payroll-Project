<x-app-layout>
    @section('title')
        {{trans('main_trans.title')}}
    @stop

    <div class="card">
        <h5 class="card-header text-start">{{trans('Employee.Employee')}}</h5>

        <div class="card-body">
            <div class="d-flex {{ app()->getLocale() == 'ar' ? 'justify-content-start' : 'justify-content-end' }}">
                <a href="{{ route('Employees.create') }}" class="btn btn-primary text-white fw-bold d-flex align-items-center">
                    <i class="bx bx-plus {{ app()->getLocale() == 'ar' ? 'ms-1' : 'me-1' }}"></i>
                    {{trans('Employee.Add_Employee')}}
                </a>
            </div>
        </div>

        <div class="table-responsive text-nowrap" style="overflow: visible !important;">
            <table class="table table-hover">
                <thead>
                <tr>
                    <th class="text-start">{{trans('Employee.Employee_name')}}</th>
                    <th class="text-start">{{trans('Employee.Employee_title')}}</th>
                    <th class="text-start">{{trans('Employee.Employee_salary')}}</th>
                    <th class="text-center">{{trans('Employee.Employee_status')}}</th>
                    <th class="text-center">{{trans('Employee.photo')}}</th>
                    <th class="text-center">{{trans('Employee.Employee_actions')}}</th>
                </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                @forelse($Employees as $Employee)
                    <tr>
                        <td class="text-start"><strong>{{$Employee->name}}</strong></td>
                        <td class="text-start">{{$Employee->specializations->name ?? '---'}}</td>
                        <td class="text-start fw-semibold text-dark">{{ number_format($Employee->basic_salary, 2) }} EGP</td>
                        <td class="text-center">
                            @if($Employee->status == 1)
                                <span class="badge bg-label-primary px-3 py-2 rounded">{{trans('Employee.active')}}</span>
                            @else
                                <span class="badge bg-label-danger px-3 py-2 rounded">{{trans('Employee.unactive')}}</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @php
                                $photo = $Employee->attachments->where('file_type', 'photo')->first();
                            @endphp
                            <div class="avatar d-flex justify-content-center align-items-center m-auto">
                                @if($photo)
                                    <img src="{{ asset('storage/employees/' . $photo->file_path) }}" alt="Avatar" class="rounded-circle" width="38" height="38" style="object-fit: cover;">
                                @else
                                    <img src="{{ asset('assets/img/avatars/1.png') }}" alt="Default Avatar" class="rounded-circle" width="38" height="38" style="object-fit: cover;">
                                @endif
                            </div>
                        </td>

                        <td class="text-center">
                            <div class="btn-group">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" data-bs-boundary="viewport" aria-expanded="false">
                                    <i class="bx bx-dots-vertical-rounded fs-4 text-muted"></i>
                                </button>
                                <ul class="dropdown-menu {{ app()->getLocale() == 'ar' ? 'dropdown-menu-start' : 'dropdown-menu-end' }} shadow">
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center" href="{{ route('Employees.edit',$Employee->id) }}">
                                            <i class="bx bx-edit-alt {{ app()->getLocale() == 'ar' ? 'ms-2' : 'me-2' }} text-primary fs-5"></i>
                                            <span>{{trans('Employee.edit')}}</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center" href="{{ route('Employees.show',$Employee->id) }}">
                                            <i class="bx bx-show {{ app()->getLocale() == 'ar' ? 'ms-2' : 'me-2' }} text-info fs-5"></i>
                                            <span>{{trans('Employee.show')}}</span>
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center text-danger" href="{{ route('Employees.destroy',$Employee->id) }}">
                                            <i class="bx bx-trash {{ app()->getLocale() == 'ar' ? 'ms-2' : 'me-2' }} fs-5"></i>
                                            <span>{{trans('Employee.delete')}}</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="text-center py-4 text-muted fw-semibold" colspan="6">{{trans('Employee.No_data_found')}}</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-transparent border-top pt-4">
            <div class="w-100">
                {{ $Employees->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</x-app-layout>
