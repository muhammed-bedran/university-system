@extends('layouts.teacher.index')

@section('title', 'لوحتي')

@section('breadcrumb')
    <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">لوحتي</a>
    </li>
@endsection

@section('content')
    <div class="home-topbar mb-4">
        <div>
            <h1> {{ __('teacher.welcome',['name'=>$teacher->name]) }}</h1>
            <p class="home-sub">بياناتك الأكاديمية في بوابة المعلم</p>
        </div>
    </div>
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title"> {{ __('teacher.details') }}</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <tbody>
                            <tr>
                                <th style="width: 35%">{{ __('teacher.name') }}</th>
                                <td>{{ $teacher->name }}</td>
                            </tr>
                            <tr>
                                <th> {{ __('teacher.employee_number') }}</th>
                                <td>{{ $teacher->employee_number }}</td>
                            </tr>
                            <tr>
                                <th> {{ __('teacher.email') }}</th>
                                <td>{{ $teacher->email }}</td>
                            </tr>
                            <tr>
                                <th> {{ __('teacher.department') }}</th>
                                <td>{{ $teacher->department->name }}</td>
                            </tr>
                            <tr>
                                <th> {{ __('teacher.faculty') }}</th>
                                <td>{{ $teacher->department->faculty->name }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title"> {{ __('teacher.summary') }} </h3>
                </div>
                <div class="card-body">
                    <p> {{ __('teacher.employee_number') }} : {{ $teacher->employee_number }}</p>
                    <p> {{ __('teacher.department') }} : {{ $teacher->department->name }}</p>
                    <p> {{ __('teacher.faculty') }} : {{ $teacher->department->faculty->name }}</p>
                </div>
            </div>
        </div>
    </div>


@endsection
