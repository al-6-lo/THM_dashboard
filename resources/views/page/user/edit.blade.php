@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"> Edit Users informations</div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success" Role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger" Role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('user.update', $user['id']) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="Name">User Name</label>
        <input type="text" class="form-control" name="Name" value="{{ $user['Name'] }}" required>
    </div>

    <div class="form-group">
        <label for="Email">Email</label>
        <input type="email" class="form-control" name="Email" value="{{ $user['Email'] }}" required>
    </div>


    <div class="form-group">
        <label for="Role">Role</label>
        <select class="form-control" name="Role" required>
            <option value="admin" {{ isset($user['Role']) && $user['Role'] == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="doctor" {{ isset($user['Role']) && $user['Role'] == 'doctor' ? 'selected' : '' }}>Doctor</option>
        </select>
    </div>

                                <button type="submit" class="btn btn-success">Save Changes </button>
                            </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection