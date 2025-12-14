@extends('layouts.master')

@section('css')
    <div style="display: none">@toastr_css</div>
@endsection

@section('title')
    Beds and Patients
@endsection

@section('page-header')
    Beds and Patients
@endsection

@section('sub-page-header')
    Beds and Patients list
@endsection

@section('PageTitle')
    Beds and Patients
@endsection

<!-- breadcrumb -->
@section('content')
    <!-- row -->
    <div class="row">
        <div class="col-xl-12 mb-30">
            <div class="card card-statistics h-100">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable" class="table table-hover table-sm table-bordered p-0" data-page-length="50"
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
                                    <th>Timestamp</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse ($beds as $bed)
            <tr>
                <td>{{ $bed['patientId'] }}</td>
                <td>{{ $bed['bedNumber'] }}</td>
                <td>{{ $bed['bedName'] }}</td>
                <td>{{ $bed['age'] }}</td>
                <td>{{ $bed['gender'] }}</td>
                <td>{{ $bed['phoneNumber'] }}</td>
                <td>{{ $bed['doctorName'] }}</td>
                <td>{{ $bed['timestamp'] }}</td> 
                <td>
                    <!-- تعديل  -->
                <a href="{{ route('rooms.edit', $bed['patientId']) }}" class="btn btn-success">
    <i class="fas fa-edit"></i>
</a>
                   <!-- حذف -->
                <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#delete_room{{ $bed['patientId'] }}" title="Delete"><i class="fa fa-trash"></i></button>
                                        </td>
                                    </tr>
                                     @include('page.rooms.destroy', ['roomId' => $bed['patientId']])

        @empty
            <tr>
                <td colspan="9">No data</td>
            </tr>
        @endforelse

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
    </tbody>
</table>
                             <!-- زر لإضافة سرير جديد -->
<button type="button" class="btn btn-success" data-toggle="modal" data-target="#addBedModal">
   +Add Bed
</button>

<!-- نافذة إدخال بيانات السرير -->
<div class="modal fade" id="addBedModal" tabindex="-1" role="dialog" aria-labelledby="addBedModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addBedModalLabel">Add New Bed</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="bedForm" action="{{ route('rooms.store') }}" method="POST">
                    @csrf

                    <!-- رقم السرير -->
                    <div class="form-group"> 
                        <label for="bedNumber">Bed Number</label>
                        <input type="text" class="form-control" id="bedNumber" name="bedNumber" value="{{ old('bedNumber') }}" required>

                        <!-- عرض رسالة الخطأ مباشرة في حال كان رقم السرير مكرر -->
                        @if(session('error'))
                            <div class="alert alert-danger mt-2">
                                {{ session('error') }}
                            </div>
                        @endif
                    </div>
                    <!-- اسم السرير -->
                    <div class="form-group">
                        <label for="bedName">Bed Name</label>
                        <input type="text" class="form-control" name="bedName" required>
                    </div>

                    <!-- العمر -->
                    <div class="form-group">
                        <label for="age">Age</label>
                        <input type="number" class="form-control" name="age" required>
                    </div>

                    <!-- الجنس -->
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select class="form-control" name="gender">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>

                    <!-- رقم الهاتف -->
                    <div class="form-group">
                        <label for="phoneNumber">Phone Number</label>
                        <input type="text" class="form-control" id="phoneNumber" name="phoneNumber" >
                        @if ($errors->has('phoneNumber'))
        <div class="text-red-500 text-sm mt-1">
            {{ $errors->first('phoneNumber') }}
        </div>
    @endif
                    </div>

                    <!-- اختيار الدكتور من القائمة -->
                   <div class="form-group">
    <label for="doctorName">Doctor Name</label>
    <select class="form-control" name="doctorName" required>
        <option value="" disabled selected>Choose a doctor</option>
        @foreach ($doctors as $doctor)
            <option value="{{ $doctor }}">{{ $doctor }}</option>
        @endforeach
    </select>
</div>

                    </div>

                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>
        </div>
    </div>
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
