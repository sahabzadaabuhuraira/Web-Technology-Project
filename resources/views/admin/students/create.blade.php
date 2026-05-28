@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="mb-0 font-weight-bold text-dark">Register New Student</h5>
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

                <form action="{{ route('students.store') }}" method="POST">
                    @csrf

                    <h6 class="text-uppercase text-primary font-weight-bold small tracking-wider mb-3">1. Login Profile Info</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label font-weight-medium text-secondary small">Full Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="e.g., Sahabzada AbuHuraira" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label font-weight-medium text-secondary small">Email Address</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="student@numl.edu.pk" class="form-control" required>
                        </div>
                        <div class="col-md-12">
                            <label for="password" class="form-label font-weight-medium text-secondary small">Account Password</label>
                            <input type="password" name="password" id="password" placeholder="Minimum 8 characters" class="form-control" required>
                        </div>
                    </div>

                    <h6 class="text-uppercase text-primary font-weight-bold small tracking-wider mb-3 border-top pt-3">2. Academic Record</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="roll_number" class="form-label font-weight-medium text-secondary small">Roll Number Identifier</label>
                            <input type="text" name="roll_number" id="roll_number" value="{{ old('roll_number') }}" placeholder="e.g., I-BSCS9248060" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label for="current_semester" class="form-label font-weight-medium text-secondary small">Current Semester</label>
                            <select name="current_semester" id="current_semester" class="form-select" required>
                                @for($i = 1; $i <= 8; $i++)
                                    <option value="{{ $i }}" {{ old('current_semester') == $i ? 'selected' : '' }}>Semester {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="department_id" class="form-label font-weight-medium text-secondary small">Faculty Department</label>
                            <select name="department_id" id="department_id" class="form-select" required>
                                <option value="" selected disabled>Select...</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-3">
                        <a href="{{ route('students.index') }}" class="btn btn-light text-secondary px-3">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm">Register Student Profile</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection