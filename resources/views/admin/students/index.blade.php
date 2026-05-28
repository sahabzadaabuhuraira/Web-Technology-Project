@extends('layouts.admin')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom">
        <div>
            <h5 class="mb-0 font-weight-bold text-dark">Student Directory</h5>
            <small class="text-muted">Manage active student enrollment profiles and academic terms</small>
        </div>
        
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <form action="{{ route('students.index') }}" method="GET" class="d-flex">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, roll, or email..." class="form-control" style="width: 220px;">
                    @if(request('search'))
                        <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">✕</a>
                    @endif
                    <button type="submit" class="btn btn-secondary px-3">Find</button>
                </div>
            </form>

            <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm px-3 shadow-sm">
                + Register Student
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase font-weight-bold small text-muted">
                    <tr>
                        <th class="ps-4" style="width: 25%;">Student Name</th>
                        <th style="width: 20%;">Roll Number</th>
                        <th style="width: 25%;">Email Address</th>
                        <th style="width: 15%;">Department</th>
                        <th style="width: 10%;">Semester</th>
                        <th class="text-end pe-4" style="width: 5%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td class="ps-4">
                                <div class="font-weight-bold text-dark">{{ $student->user->name }}</div>
                            </td>
                            <td><span class="badge bg-light text-primary border px-2.5 py-1.5 font-monospace font-weight-bold">{{ $student->roll_number }}</span></td>
                            <td class="text-secondary font-semibold">{{ $student->user->email }}</td>
                            <td><span class="badge bg-light text-secondary border px-2.5 py-1.5">{{ $student->department->code }}</span></td>
                            <td><span class="badge bg-dark text-white px-2.5 py-1.5">Sem {{ $student->current_semester }}</span></td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('students.edit', $student->id) }}" class="btn btn-outline-secondary btn-sm px-2.5">Edit</a>
                                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Permanently remove this student profile? Their system login account will be deleted.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm px-2.5">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted text-opacity-50 italic">
                                No registered student profiles found in the directory database. Click "+ Register Student" to start.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection