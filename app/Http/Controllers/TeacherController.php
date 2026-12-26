<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:admin')->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Teacher::class);

        $teachers = Teacher::with('user', 'subjects')->get();

        return view('teacher.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Teacher::class);

        return view('teacher.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Teacher::class);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'employee_id' => 'required|string|unique:teachers',
            'qualification' => 'required|string',
            'specialization' => 'required|string',
            'hire_date' => 'required|date',
            'salary' => 'required|numeric',
            'status' => 'required|in:active,on_leave,terminated',
        ]);

        $teacher = Teacher::create($validated);

        return redirect()->route('teacher.dashboard')
            ->with('status', "Teacher {$teacher->user->name} created successfully.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        $this->authorize('view', $teacher);

        return view('teacher.show', compact('teacher'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        $this->authorize('update', $teacher);

        return view('teacher.edit', compact('teacher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {
        $this->authorize('update', $teacher);

        $validated = $request->validate([
            'user_id' => 'sometimes|exists:users,id',
            'employee_id' => 'sometimes|string|unique:teachers,employee_id,'.$teacher->id,
            'qualification' => 'sometimes|string',
            'specialization' => 'sometimes|string',
            'hire_date' => 'sometimes|date',
            'salary' => 'sometimes|numeric',
            'status' => 'sometimes|in:active,on_leave,terminated',
        ]);

        $teacher->update($validated);

        return redirect()->route('teacher.dashboard')
            ->with('status', "Teacher {$teacher->user->name} updated successfully.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        $this->authorize('delete', $teacher);

        $teacher->delete();

        return redirect()->route('teacher.dashboard')
            ->with('status', "Teacher {$teacher->user->name} deleted successfully.");
    }
}
