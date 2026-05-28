@extends('layouts.admin')

@section('content')
<div class="row g-4 mb-4">
    
    <div class="col-12">
        <div class="p-5 mb-4 bg-white rounded-3 shadow-sm border border-gray-100">
            <div class="container-fluid py-2">
                <h1 class="display-6 font-weight-bold text-dark">Welcome back, {{ Auth::user()->name }}!</h1>
                <p class="col-md-8 fs-6 text-muted mt-2">You are securely logged into the master administration module. Use the navigation panel on the left to organize campus configurations, course assignments, and registration controls.</p>
                <span class="badge bg-primary px-3 py-2 text-uppercase font-monospace tracking-wider mt-2">Role: System Administrator</span>
            </div>
        </div>
    </div>

</div>

<h5 class="font-weight-bold text-dark mb-4 text-uppercase tracking-wider small">Administrative Operations</h5>
<div class="row g-4">

    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0 transition-all hover-shadow">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="badge bg-light text-dark border">Core Module</span>
                </div>
                <h5 class="font-weight-bold text-dark mb-2">Academic Faculties</h5>
                <p class="card-text text-muted small mb-4">Configure university blocks, establish operational department codes, and update baseline tracking criteria.</p>
                <a href="{{ route('departments.index') }}" class="btn btn-outline-primary btn-sm w-100 py-2">Open Departments</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0 transition-all hover-shadow">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="badge bg-light text-dark border">Catalog</span>
                </div>
                <h5 class="font-weight-bold text-dark mb-2">Course Management</h5>
                <p class="card-text text-muted small mb-4">Define degree structures, assign course catalog codes, and specify credit hour assignments for graduation tracks.</p>
                <a href="{{ route('courses.index') }}" class="btn btn-outline-primary btn-sm w-100 py-2">Open Course Registry</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0 transition-all hover-shadow">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="badge bg-light text-dark border">Access Control</span>
                </div>
                <h5 class="font-weight-bold text-dark mb-2">Faculty Directory</h5>
                <p class="card-text text-muted small mb-4">Register new instructor portal permissions, automatically set up system roles, and link profiles to departments.</p>
                <a href="{{ route('instructors.index') }}" class="btn btn-outline-primary btn-sm w-100 py-2">Open Staff Directory</a>
            </div>
        </div>
    </div>

</div>
@endsection