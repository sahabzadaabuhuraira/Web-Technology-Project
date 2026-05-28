<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduPortal - Admin Panel</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand font-weight-bold" href="{{ route('dashboard') }}">EduPortal Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">Logout</button>
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid my-4">
        <div class="row">
            
            <div class="col-md-3 col-lg-2 mb-4">
                <div class="list-group shadow-sm sticky-top" style="top: 20px;">
                    <div class="list-group-item bg-secondary text-white font-weight-bold disabled text-uppercase small tracking-wider">Navigation</div>
                    <a href="{{ route('departments.index') }}" class="list-group-item list-group-item-action {{ Request::is('admin/departments*') ? 'active' : '' }}">Departments</a>
                    <a href="{{ route('courses.index') }}" class="list-group-item list-group-item-action {{ Request::is('admin/courses*') ? 'active' : '' }}">Courses</a>
                    <a href="{{ route('instructors.index') }}" class="list-group-item list-group-item-action {{ Request::is('admin/instructors*') ? 'active' : '' }}">Instructors</a>
                    <a href="{{ route('students.index') }}" class="list-group-item list-group-item-action {{ Request::is('admin/students*') ? 'active' : '' }}">Students Directory</a>
                </div>
            </div>

            <div class="col-md-9 col-lg-10">
                
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <strong>Success!</strong> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
                
            </div>
        </div>
    </div>

</body>
</html>