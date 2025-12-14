@extends('layouts.master')

@section('css')
    <div style="display: none">@toastr_css</div>
@endsection

@section('title')
Edit bed
@endsection

@section('page-header')
    <!-- breadcrumb -->
@section('PageTitle')
Edit bed
@endsection

@section('sub-page-header')
Edit bed informations for the patient
@endsection
<!-- breadcrumb -->

@section('content')
    <!-- row -->
    <div class="row">
        <div class="col-md-12 mb-30">
            <div class="card card-statistics h-100">
                <div class="card-body">
                    <div class="col-xs-12">
                        <div class="col-md-12">
                            <br>
                            <form action="{{ route('rooms.update', $bed['patientId']) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label for="doctorName"> Doctor Name</label>
                                    <input type="text" class="form-control" name="doctorName" value="{{ $bed['doctorName'] }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="phoneNumber">Phone Number </label>
                                    <input type="text" class="form-control" name="phoneNumber" value="{{ $bed['phoneNumber'] }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="gender">gender</label>
                                    <select class="form-control" name="gender" required>
                                    <option value="Male" {{ isset($bed['gender']) && $bed['gender'] == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ isset($bed['gender']) && $bed['gender'] == 'Female' ? 'selected' : '' }}>Female</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="bedNumber">Bed Number </label>
                                    <input type="text" class="form-control" name="bedNumber" value="{{ $bed['bedNumber'] }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="bedName">Patient Name </label>
                                    <input type="text" class="form-control" name="bedName" value="{{ $bed['bedName'] }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="age">Age</label>
                                    <input type="number" class="form-control" name="age" value="{{ $bed['age'] }}" required>
                                </div>

                                <button type="submit" class="btn btn-success">Save Changes </button>
                            </form>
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
