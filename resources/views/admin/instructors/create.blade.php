@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="mb-0 font-weight-bold text-dark">Register New Instructor</h5>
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

                <form action="{{ route('instructors.store') }}" method="POST">
                    @csrf

                    <h6 class="text-uppercase text-primary font-weight-bold small tracking-wider mb-3">1. Portal Login Account</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label font-weight-medium text-secondary small">Full Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="e.g., Dr. Kamran Khan" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label font-weight-medium text-secondary small">Email Address</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="kamran@numl.edu.pk" class="form-control" required>
                        </div>
                        <div class="col-md-12">
                            <label for="password" class="form-label font-weight-medium text-secondary small">Initial Account Password</label>
                            <input type="password" name="password" id="password" placeholder="Minimum 8 characters" class="form-control" required>
                        </div>
                    </div>

                    <h6 class="text-uppercase text-primary font-weight-bold small tracking-wider mb-3 border-top pt-3">2. Faculty Assignment Details</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="department_id" class="form-label font-weight-medium text-secondary small">Faculty Department</label>
                            <select name="department_id" id="department_id" class="form-select" required>
                                <option value="" selected disabled>Choose department...</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                        {{ $dept->name }} ({{ $dept->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="designation" class="form-label font-weight-medium text-secondary small">Academic Designation</label>
                            <input type="text" name="designation" id="designation" value="{{ old('designation') }}" placeholder="e.g., Assistant Professor, Lecturer" class="form-control" required>
                        </div>
                        <div class="col-md-12">
                            <label for="phone_number" class="form-label font-weight-medium text-secondary small">Contact Phone Number (Optional)</label>
                            <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number') }}" placeholder="e.g., +92 300 1234567" class="form-control">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-3">
                        <a href="{{ route('instructors.index') }}" class="btn btn-light text-secondary px-3">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm">Complete Registration</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection