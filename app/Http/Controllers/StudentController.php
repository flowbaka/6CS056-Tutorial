<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $students = Gate::allows('view-all')
            ? Student::latest()->get()
            : $request->user()->students()->latest()->get();

        return view('student.list', ['students' => $students]);
    }

    public function create(): View
    {
        return view('student.create', ['student' => new Student]);
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $student = $request->user()->students()->create($request->validated());

        return redirect()->route('students.index')->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student): View|RedirectResponse
    {
        if (Gate::denies('manage-student', $student)) {
            return redirect()->route('students.index')->with('error', 'You are not authorized to view this student.');
        }

        return view('student.detail', ['student' => $student]);
    }

    public function edit(Student $student): View|RedirectResponse
    {
        if (Gate::denies('manage-student', $student)) {
            return redirect()->route('students.index')->with('error', 'You are not authorized to edit this student.');
        }

        return view('student.edit', ['student' => $student]);
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        if (Gate::denies('manage-student', $student)) {
            return redirect()->route('students.index')->with('error', 'You are not authorized to update this student.');
        }

        $student->update($request->validated());

        return redirect()->route('students.show', $student)->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student): RedirectResponse
    {
        if (Gate::denies('manage-student', $student)) {
            return redirect()->route('students.index')->with('error', 'You are not authorized to delete this student.');
        }

        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}
