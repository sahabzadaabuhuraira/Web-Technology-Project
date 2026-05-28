@extends('layouts.admin')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom">
        <div>
            <h5 class="mb-0 font-weight-bold text-dark">Faculty Directory</h5>
            <small class="text-muted">Manage system instructor accounts and faculty portal access</small>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <form action="{{ route('instructors.index') }}" method="GET" class="d-flex">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or title..." class="form-control" style="width: 200px;">
                    @if(request('search'))
                        <a href="{{ route('instructors.index') }}" class="btn btn-outline-secondary">✕</a>
                    @endif
                    <button type="submit" class="btn btn-secondary px-3">Find</button>
                </div>
            </form>
            <a href="{{ route('instructors.create') }}" class="btn btn-primary btn-sm px-3 shadow-sm">
                + Add New Instructor
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase font-weight-bold small text-muted">
                    <tr>
                        <th class="ps-4" style="width: 25%;">Instructor Name</th>
                        <th style="width: 25%;">Email Address</th>
                        <th style="width: 20%;">Department</th>
                        <th style="width: 20%;">Designation</th>
                        <th class="text-end pe-4" style="width: 10%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($instructors as $instructor)
                        <tr>
                            <td class="ps-4">
                                <div class="font-weight-bold text-dark">{{ $instructor->user->name }}</div>
                                <small class="text-muted font-monospace text-xs">{{ $instructor->phone_number ?? 'No Phone Contact' }}</small>
                            </td>
                            <td class="text-secondary font-semibold">{{ $instructor->user->email }}</td>
                            <td><span class="badge bg-light text-secondary border px-2.5 py-1.5 font-weight-bold">{{ $instructor->department->name }} ({{ $instructor->department->code }})</span></td>
                            <td><span class="badge bg-dark text-white px-2.5 py-1.5">{{ $instructor->designation }}</span></td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('instructors.edit', $instructor->id) }}" class="btn btn-outline-secondary btn-sm px-2.5">Edit</a>
                                    <form action="{{ route('instructors.destroy', $instructor->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to completely remove this instructor account? Their login profile will be permanently deleted.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm px-2.5">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted text-opacity-50 italic">
                                No registered instructor profiles found in the directory. Click "+ Add New Instructor" to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection