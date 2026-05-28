@extends('layouts.admin')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom">
        <div>
            <h5 class="mb-0 font-weight-bold text-dark">Academic Departments</h5>
            <small class="text-muted">Manage university departments and academic faculties</small>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <form action="{{ route('departments.index') }}" method="GET" class="d-flex">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or code..." class="form-control" style="width: 200px;">
                    @if(request('search'))
                        <a href="{{ route('departments.index') }}" class="btn btn-outline-secondary">✕</a>
                    @endif
                    <button type="submit" class="btn btn-secondary px-3">Find</button>
                </div>
            </form>
            <a href="{{ route('departments.create') }}" class="btn btn-primary btn-sm px-3 shadow-sm">
                + Add Department
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase font-weight-bold small text-muted">
                    <tr>
                        <th class="ps-4" style="width: 10%;">ID</th>
                        <th style="width: 20%;">Code</th>
                        <th style="width: 50%;">Department Name</th>
                        <th class="text-end pe-4" style="width: 20%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departments as $dept)
                        <tr>
                            <td class="ps-4 text-secondary font-weight-bold">{{ $dept->id }}</td>
                            <td><span class="badge bg-light text-dark border px-2.5 py-1.5 font-monospace">{{ $dept->code }}</span></td>
                            <td class="text-dark font-weight-medium">{{ $dept->name }}</td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('departments.edit', $dept->id) }}" class="btn btn-outline-secondary btn-sm px-2.5">Edit</a>
                                    
                                    <form action="{{ route('departments.destroy', $dept->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this department? This will delete all connected courses and instructors!');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm px-2.5">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted text-opacity-50 italic">
                                No academic departments discovered in the system database. Click "+ Add Department" to start.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection