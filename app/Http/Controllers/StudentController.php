<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Gate::allows('view-all')
            ? Student::query()
            : $request->user()->students();

        $request->validate(['page' => 'sometimes|integer|min:1', 'search' => 'nullable|string|max:255']);
        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $students = $query->latest()->orderByDesc('id')->paginate(10, ['id','name','email','phone','user_id']);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'data' => $students->getCollection()->makeHidden('user_id'),
                'current_page' => $students->currentPage(),
                'last_page' => $students->lastPage(),
            ]);
        }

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

    public function delete(Student $student): View
    {
        Gate::authorize('manage-student', $student);

        return view('student.partials.delete-confirmation', ['student' => $student]);
    }

    public function destroy(Request $request, Student $student): RedirectResponse|Response
    {
        if ($request->ajax()) {
            Gate::authorize('manage-student', $student);
            $student->delete();

            return response()->noContent();
        }

        if (Gate::denies('manage-student', $student)) {
            return redirect()->route('students.index')->with('error', 'You are not authorized to delete this student.');
        }

        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}
