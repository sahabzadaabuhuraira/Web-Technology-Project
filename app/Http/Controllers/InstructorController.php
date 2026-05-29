<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Instructor;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InstructorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Instructor::with(['user', 'department']);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('designation', 'LIKE', "%{$search}%")
                ->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'LIKE', "%{$search}%")
                                ->orWhere('email', 'LIKE', "%{$search}%");
                });
            });
        }

        $instructors = $query->get();
        return view('admin.instructors.index', compact('instructors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::all();
        return view('admin.instructors.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|string|email|max:255|unique:users,email',
            'password'      => 'required|string|min:8',
            'department_id' => 'required|exists:departments,id',
            'designation'   => 'required|string|max:255',
            'phone_number'  => 'nullable|string|max:20',
        ]);

        DB::transaction(function () use ($request) {
            
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
            ]);

            $user->assignRole('Teacher');

            Instructor::create([
                'user_id'       => $user->id,
                'department_id' => $request->department_id,
                'designation'   => $request->designation,
                'phone_number'  => $request->phone_number,
            ]);
        });

        return redirect()->route('instructors.index')->with('success', 'Instructor profile and login account created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Instructor $instructor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Instructor $instructor)
    {
        $departments = Department::all();
        return view('admin.instructors.edit', compact('instructor', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Instructor $instructor)
    {
        $user = $instructor->user;

        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'department_id' => 'required|exists:departments,id',
            'designation'   => 'required|string|max:255',
            'phone_number'  => 'nullable|string|max:20',
        ]);

        DB::transaction(function () use ($request, $instructor, $user) {
            $user->update([
                'name'  => $request->name,
                'email' => $request->email,
            ]);

            $instructor->update([
                'department_id' => $request->department_id,
                'designation'   => $request->designation,
                'phone_number'  => $request->phone_number,
            ]);
        });

        return redirect()->route('instructors.index')->with('success', 'Instructor updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Instructor $instructor)
    {
        $user = $instructor->user;
        $user->delete();
        return redirect()->route('instructors.index')->with('success', 'Instructor and user account permanently removed.');
    }

    private string $apiBase;
    public function __construct()
    {
        $this->apiBase = config('app.api_base_url');
    }
}
