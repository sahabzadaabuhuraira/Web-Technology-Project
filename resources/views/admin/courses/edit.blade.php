@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="mb-0 font-weight-bold text-dark">Modify Course Details</h5>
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

                <form action="{{ route('courses.update', $course->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="course_code" class="form-label font-weight-medium text-secondary small">Course Code</label>
                        <input type="text" name="course_code" id="course_code" value="{{ old('course_code', $course->course_code) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label font-weight-medium text-secondary small">Course Title</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $course->name) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="credit_hours" class="form-label font-weight-medium text-secondary small">Credit Hours</label>
                        <select name="credit_hours" id="credit_hours" class="form-select" required>
                            @for($i = 1; $i <= 4; $i++)
                                <option value="{{ $i }}" {{ old('credit_hours', $course->credit_hours) == $i ? 'selected' : '' }}>
                                    {{ $i }} Credit {{ $i > 1 ? 'Hours' : 'Hour' }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="department_id" class="form-label font-weight-medium text-secondary small">Department Assignment</label>
                        <select name="department_id" id="department_id" class="form-select" required>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id', $course->department_id) == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }} ({{ $dept->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-3">
                        <a href="{{ route('courses.index') }}" class="btn btn-light text-secondary px-3">Cancel</a>
                        <button type="submit" class="btn btn-success text-white px-4 shadow-sm">Update Course</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection