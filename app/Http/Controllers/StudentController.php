<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Student::with(['user', 'department']);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('roll_number', 'LIKE', "%{$search}%")
                ->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'LIKE', "%{$search}%")
                                ->orWhere('email', 'LIKE', "%{$search}%");
                });
            });
        }

        $students = $query->get();
        return view('admin.students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::all();
        return view('admin.students.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|string|email|max:255|unique:users,email',
            'password'         => 'required|string|min:8',
            'department_id'    => 'required|exists:departments,id',
            'roll_number'      => 'required|string|max:50|unique:students,roll_number',
            'current_semester' => 'required|integer|min:1|max:8',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
            ]);

            $user->assignRole('Student');

            Student::create([
                'user_id'          => $user->id,
                'department_id'    => $request->department_id,
                'roll_number'      => strtoupper($request->roll_number),
                'current_semester' => $request->current_semester,
            ]);
        });

        return redirect()->route('students.index')->with('success', 'Student registered successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $departments = Department::all();
        return view('admin.students.edit', compact('student', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $user = $student->user;

        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'department_id'    => 'required|exists:departments,id',
            'roll_number'      => 'required|string|max:50|unique:students,roll_number,' . $student->id,
            'current_semester' => 'required|integer|min:1|max:8',
        ]);

        DB::transaction(function () use ($request, $student, $user) {
            $user->update([
                'name'  => $request->name,
                'email' => $request->email,
            ]);

            $student->update([
                'department_id'    => $request->department_id,
                'roll_number'      => strtoupper($request->roll_number),
                'current_semester' => $request->current_semester,
            ]);
        });

        return redirect()->route('students.index')->with('success', 'Student profile updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $user = $student->user;
        $user->delete();
        return redirect()->route('students.index')->with('success', 'Student account removed.');
    }

    private string $apiBase;
    public function __construct()
    {
        $this->apiBase = config('app.api_base_url');
    }
}
