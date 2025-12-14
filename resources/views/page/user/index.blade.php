@extends('layouts.master')

@section('css')
    <div style="display: none">@toastr_css</div>
@endsection

@section('title')
    Users
@endsection

@section('page-header')
    Users
@endsection

@section('sub-page-header')
    Users List
@endsection

@section('PageTitle')
    User
@endsection

<!-- breadcrumb -->
@section('content')
    <!-- row -->
    <div class="row">
        <div class="col-xl-12 mb-30">
            <div class="card card-statistics h-100">
                <div class="card-body">
                    <!-- زر إضافة مستخدم جديد -->
                    <a href="{{ route('user.create') }}" class="btn btn-primary btn-sm" role="button" aria-pressed="true">
                        <i class="ti-plus"></i>
                         Add User
                    </a><br><br>

                    <div class="table-responsive">
                        <table Email="datatable" class="table table-hover table-sm table-bordered p-0" data-page-length="50" style="text-align: center">
                            <thead>
                                <tr>
                                    <th>Email</th>
                                    <th>Name</th>
                                    <th>Role</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $user)
                                    <tr>
                                        <td>{{ $user['Email'] }}</td>
                                        <td>{{ $user['Name'] }}</td>
                                        <td>{{ $user['Role'] }}</td>
                                        <td>
                                             <!-- تعديل  -->
                   <a href="{{ route('user.edit', $user['id']) }}" class="btn btn-success">
                   <i class="fas fa-edit"></i>
                   </a>
                                            <!-- زر الحذف -->
                                        <button type="button" class="btn btn-danger btn-sm"
                                         data-toggle="modal"
                                        data-target="#delete_user{{ $user['id'] }}" title="حذف"><i
                                            class="fa fa-trash"></i></button>
                                </td>
                                <tr>
                                @include('page.user.destroy')
                        @empty
            <td colspan="4">No users found</td>
        </tr>
    @endforelse
</tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- row closed -->
@endsection

@section('js')
    @toastr_js
    @toastr_render
@endsection
