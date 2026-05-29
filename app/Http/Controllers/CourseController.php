<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Course::with('department');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('course_code', 'LIKE', "%{$search}%")
                ->orWhere('name', 'LIKE', "%{$search}%")
                ->orWhereHas('department', function ($deptQuery) use ($search) {
                    $deptQuery->where('code', 'LIKE', "%{$search}%");
                });
            });
        }

        $courses = $query->get();
        return view('admin.courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::all();
        return view('admin.courses.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'course_code'   => 'required|string|max:20|unique:courses,course_code',
            'name'          => 'required|string|max:255',
            'credit_hours'  => 'required|integer|min:1|max:4',
            'department_id' => 'required|exists:departments,id',
        ]);

        Course::create($request->all());
        return redirect()->route('courses.index')->with('success', 'Course added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        $departments = Department::all();
        return view('admin.courses.edit', compact('course', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        $request->validate([
            'course_code'   => 'required|string|max:20|unique:courses,course_code,',
            'name'          => 'required|string|max:255',
            'credit_hours'  => 'required|integer|min:1|max:4',
            'department_id' => 'required|exists:departments,id',
        ]);

        $course->update($request->all());
        return redirect()->route('courses.index')->with('success', 'Course updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course removed successfully!');
    }

    private string $apiBase;
    public function __construct()
    {
        $this->apiBase = config('app.api_base_url');
    }
}
