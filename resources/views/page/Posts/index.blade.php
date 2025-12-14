@extends('layouts.master')
@section('title')
previous patients list
@endsection
@section('page-header')
previous patients 
@endsection
@section('sub-page-header')
previous patients list
@endsection
@section('PageTitle')
previous patient
@endsection
<!-- breadcrumb -->
@section('content') 
    <!-- row -->
    <div class="row">

        <div class="col-xl-12 mb-30">
            <div class="card card-statistics h-100">
                <div class="card-body">
                    <!-- <a type="button"class="btn btn-primary btn-sm text-light" role="button" data-toggle="modal"
                        data-target="#create" aria-pressed="true" title="Add post">
                        <i class="ti-plus"></i>
                        Add
                        post</a> -->
                    <br><br>
                    @include('page.posts.create')
                    <div class="table-responsive">
                        <table id="datatable" class="table  table-hover table-sm table-bordered p-0" data-page-length="50"
                            style="text-align: center">
                            <thead>
                                <tr>
                                <th>Patient ID</th>
            <th>Bed Number</th>
            <th>Bed Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Phone Number</th>
            <th>Doctor Name</th>
            <th>Deleted At</th>
            <th>Timestamp</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse ($previous_patients as $previous_patient)
                                    <tr>
                <td>{{ $previous_patient['patientId'] }}</td>
                <td>{{ $previous_patient['bedNumber'] }}</td>
                <td>{{ $previous_patient ['bedName'] }}</td>
                <td>{{ $previous_patient ['age'] }}</td>
                <td>{{ $previous_patient ['gender'] }}</td>
                <td>{{ $previous_patient ['phoneNumber'] }}</td>
                <td>{{ $previous_patient ['doctorName'] }}</td>
                <td>{{ $previous_patient ['deletedAt'] }}</td>
                <td>{{ $previous_patient ['timestamp'] }}</td>
                                        
                                    </tr>
                                @empty
                                @endforelse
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
