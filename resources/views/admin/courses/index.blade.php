@extends('layouts.admin')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom">
        <div>
            <h5 class="mb-0 font-weight-bold text-dark">Course Catalog</h5>
            <small class="text-muted">Manage academic course registries and credit hours assignment</small>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <form action="{{ route('courses.index') }}" method="GET" class="d-flex">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search course or dept..." class="form-control" style="width: 200px;">
                    @if(request('search'))
                        <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">✕</a>
                    @endif
                    <button type="submit" class="btn btn-secondary px-3">Find</button>
                </div>
            </form>
            <a href="{{ route('courses.create') }}" class="btn btn-primary btn-sm px-3 shadow-sm">
                + Add New Course
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase font-weight-bold small text-muted">
                    <tr>
                        <th class="ps-4" style="width: 15%;">Course Code</th>
                        <th style="width: 45%;">Course Title</th>
                        <th style="width: 15%;">Credit Hours</th>
                        <th style="width: 15%;">Department</th>
                        <th class="text-end pe-4" style="width: 10%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                        <tr>
                            <td class="ps-4"><span class="badge bg-light text-primary border px-2.5 py-1.5 font-monospace">{{ $course->course_code }}</span></td>
                            <td class="text-dark font-weight-medium">{{ $course->name }}</td>
                            <td><span class="badge bg-secondary px-2.5 py-1.5">{{ $course->credit_hours }} Cr. Hr</span></td>
                            <td><span class="text-secondary font-weight-bold">{{ $course->department->code }}</span></td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-outline-secondary btn-sm px-2.5">Edit</a>
                                    <form action="{{ route('courses.destroy', $course->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this course?');">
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
                                No academic courses discovered in the catalog. Click "+ Add New Course" to start.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection