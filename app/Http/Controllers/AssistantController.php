<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class AssistantController extends Controller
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
        $this->authorize('viewAny', Student::class);

        $students = Student::with('user', 'currentGrade', 'enrollments')->get();

        return view('assistant.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Student::class);

        return view('assistant.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Student::class);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'student_number' => 'required|string|unique:students',
            'current_grade_id' => 'required|exists:grades,id',
            'enrollment_status' => 'required|in:active,graduated,dropped',
            'date_of_birth' => 'required|date',
            'parent_name' => 'required|string',
            'parent_phone' => 'required|string',
            'address' => 'required|string',
        ]);

        $student = Student::create($validated);

        return redirect()->route('assistant.dashboard')
            ->with('status', "Student {$student->user->name} created successfully.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $this->authorize('view', $student);

        return view('assistant.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $this->authorize('update', $student);

        return view('assistant.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $this->authorize('update', $student);

        $validated = $request->validate([
            'user_id' => 'sometimes|exists:users,id',
            'student_number' => 'sometimes|string|unique:students,student_number,'.$student->id,
            'current_grade_id' => 'sometimes|exists:grades,id',
            'enrollment_status' => 'sometimes|in:active,graduated,dropped',
            'date_of_birth' => 'sometimes|date',
            'parent_name' => 'sometimes|string',
            'parent_phone' => 'sometimes|string',
            'address' => 'sometimes|string',
        ]);

        $student->update($validated);

        return redirect()->route('assistant.dashboard')
            ->with('status', "Student {$student->user->name} updated successfully.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $this->authorize('delete', $student);

        $student->delete();

        return redirect()->route('assistant.dashboard')
            ->with('status', "Student {$student->user->name} deleted successfully.");
    }
}
