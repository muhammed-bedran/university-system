@extends('layouts.dashboard.index')

@section('title', 'قائمة المعلمين')
@section('breadcrumb')
    <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link"> قائمة المعلمين </a>
    </li>
@endsection
@section('content')
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-box">
                <div class="stat-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">4,280</div>
                    <div class="stat-label">إجمالي المعلمين</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-box">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">3,910</div>
                    <div class="stat-label">منتظم</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-box">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">245</div>
                    <div class="stat-label">تحت المراجعة</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-box">
                <div class="stat-icon">
                    <i class="fas fa-pause-circle"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">125</div>
                    <div class="stat-label">موقوف أكاديمياً</div>
                </div>
            </div>
        </div>
    </div>
    
    <x-flash-message />
    <div class="card table-card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list-alt ml-2"></i>
                قائمة المعلمين
            </h3>
            <div class="card-tools">

                <a href="{{ route('dashboard.teachers.create') }}" class="btn btn-primary btn-sm">

                    <i class="fas fa-plus ml-1"></i> {{ __('dashboard.add_teacher') }} 

                </a>
            </div>
        </div>
        <div class="card-body">
            <table id="studentsTable" class="table table-bordered table-striped table-hover table-navy" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th> الرقم الوظيفي </th>
                        <th>اسم المعلم</th>
                        <th>البريد الإلكتروني</th>
                        <th>الكلية</th>
                        <th>القسم/ الإختصاص</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($teachers as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->employee_number }}</td>
                            <td><strong> {{ $item->name }} </strong></td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->department->faculty->name }}</td>
                            <td> {{ $item->department->name }}</td>
                            
                            <td class="actions-cell">
                                <div class="table-actions">
                                    <a class="btn btn-primary btn-action" href="{{ route('dashboard.teachers.show', $item->id) }}" title="عرض">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a class="btn btn-warning btn-action" href="{{ route('dashboard.teachers.edit', $item->id) }}" title="تعديل">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('dashboard.teachers.destroy', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-action" title="حذف"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach


                </tbody>
            </table>
        </div>
    </div>
@endsection







@push('styles')
    <style>
        .actions-cell {
            white-space: nowrap;
            width: 1%;
            text-align: center;
        }

        .table-actions {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .table-actions form {
            display: inline-flex;
            margin: 0;
        }

        .table-actions .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
    </style>
@endpush
@push('scripts')
    <script>

    </script>
@endpush