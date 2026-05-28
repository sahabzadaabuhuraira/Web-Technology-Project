@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="mb-0 font-weight-bold text-dark">Modify Instructor Account</h5>
            </div>
            <div class="card-body p-4">
                
                @if ($errors->any())
                    <div class="alert alert-danger shadow-sm mb-4 small" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('instructors.update', $instructor->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <h6 class="text-uppercase text-secondary font-weight-bold small tracking-wider mb-3">Login Credentials</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label font-weight-medium text-secondary small">Full Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $instructor->user->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label font-weight-medium text-secondary small">Email Address</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $instructor->user->email) }}" class="form-control" required>
                        </div>
                    </div>

                    <h6 class="text-uppercase text-secondary font-weight-bold small tracking-wider mb-3 border-top pt-3">Faculty Profile Info</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="department_id" class="form-label font-weight-medium text-secondary small">Faculty Department</label>
                            <select name="department_id" id="department_id" class="form-select" required>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id', $instructor->department_id) == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->name }} ({{ $dept->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="designation" class="form-label font-weight-medium text-secondary small">Designation</label>
                            <input type="text" name="designation" id="designation" value="{{ old('designation', $instructor->designation) }}" class="form-control" required>
                        </div>
                        <div class="col-md-12">
                            <label for="phone_number" class="form-label font-weight-medium text-secondary small">Contact Phone Number</label>
                            <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number', $instructor->phone_number) }}" class="form-control">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-3">
                        <a href="{{ route('instructors.index') }}" class="btn btn-light text-secondary px-3">Cancel</a>
                        <button type="submit" class="btn btn-success text-white px-4 shadow-sm">Update Profile</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection