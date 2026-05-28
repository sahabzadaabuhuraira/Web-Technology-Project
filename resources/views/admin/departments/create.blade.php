@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="mb-0 font-weight-bold text-dark">Create Department</h5>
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

                <form action="{{ route('departments.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label font-weight-medium text-secondary small">Department Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="e.g., Computer Science" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label for="code" class="form-label font-weight-medium text-secondary small">Department Code</label>
                        <input type="text" name="code" id="code" value="{{ old('code') }}" placeholder="e.g., CS" class="form-control" required>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-3">
                        <a href="{{ route('departments.index') }}" class="btn btn-light text-secondary px-3">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm">Save Department</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection