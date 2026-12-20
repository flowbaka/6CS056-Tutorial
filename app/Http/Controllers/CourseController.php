<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Gate::allows('view-all')
            ? Course::query()
            : $request->user()->courses();

        $request->validate(['page' => 'sometimes|integer|min:1', 'search' => 'nullable|string|max:255']);
        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('difficulty', 'like', "%{$search}%");
            });
        }

        $courses = $query->latest()->orderByDesc('id')->paginate(10, ['id','name','duration','fee','difficulty','is_active','user_id']);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'data' => $courses->getCollection()->makeHidden('user_id'),
                'current_page' => $courses->currentPage(),
                'last_page' => $courses->lastPage(),
            ]);
        }

        return view('course.list', ['courses' => $courses]);
    }

    public function create(): View
    {
        return view('course.create', ['course' => new Course]);
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $course = $request->user()->courses()->create($request->validated());

        return redirect()->route('courses.index')->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course): View|RedirectResponse
    {
        if (Gate::denies('manage-course', $course)) {
            return redirect()->route('courses.index')->with('error', 'You are not authorized to view this course.');
        }

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course): View|RedirectResponse
    {
        if (Gate::denies('manage-course', $course)) {
            return redirect()->route('courses.index')->with('error', 'You are not authorized to edit this course.');
        }

        return view('course.edit', ['course' => $course]);
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        if (Gate::denies('manage-course', $course)) {
            return redirect()->route('courses.index')->with('error', 'You are not authorized to update this course.');
        }

        $course->update($request->validated());

        return redirect()->route('courses.show', $course)->with('success', 'Course updated successfully!');
    }

    public function delete(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('course.partials.delete-confirmation', ['course' => $course]);
    }

    public function destroy(Request $request, Course $course): RedirectResponse|Response
    {
        if ($request->ajax()) {
            Gate::authorize('manage-course', $course);
            $course->delete();

            return response()->noContent();
        }

        if (Gate::denies('manage-course', $course)) {
            return redirect()->route('courses.index')->with('error', 'You are not authorized to delete this course.');
        }

        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully!');
    }
}
