@extends('layouts.app')

@section('title', $course->name)

@section('content')
    <div class="w-full max-w-3xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('courses.index') }}" class="text-sm font-medium text-blue-600 hover:underline">&larr; Back to courses</a>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between pb-4 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-gray-900">{{ $course->name }}</h2>

                @can('manage-course', $course)
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('courses.edit', $course) }}"
                           class="px-3 py-1.5 text-sm font-medium rounded-md bg-blue-600 text-white hover:bg-blue-700 transition">
                            Edit course
                        </a>
                        @include('partials.delete-form', ['action' => route('courses.destroy', $course), 'confirmation' => 'Delete this course?', 'label' => 'Delete course ' . $course->name])
                    </div>
                @endcan
            </div>

            <dl class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <dt class="text-sm text-gray-500">Description</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900 whitespace-pre-line break-words">{{ $course->description ?: 'No description provided.' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Duration</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $course->duration }} {{ $course->duration === 1 ? 'week' : 'weeks' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Fee</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $course->formatted_fee }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Difficulty</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $course->difficulty }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Status</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $course->is_active ? 'Active' : 'Inactive' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Created at</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $course->created_at->format('j M Y, H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Updated at</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $course->updated_at->format('j M Y, H:i') }}</dd>
                </div>
            </dl>
        </div>
    </div>
@endsection
