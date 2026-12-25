@props(['course'])

@php
    $difficultyClasses = match ($course->difficulty) {
        'Easy' => 'bg-emerald-100 text-emerald-800',
        'Medium' => 'bg-amber-100 text-amber-800',
        'Hard' => 'bg-red-100 text-red-800',
        default => 'bg-gray-100 text-gray-700',
    };
@endphp

<article class="bg-white border border-gray-200 rounded-lg shadow-sm p-5 flex flex-col justify-between">
    <div>
        <div class="flex items-start justify-between gap-2">
            <h3 class="text-base font-semibold text-gray-900">{{ $course->name }}</h3>
            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium shrink-0 {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                {{ $course->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>

        <div class="mt-2">
            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $difficultyClasses }}">
                {{ $course->difficulty }}
            </span>
        </div>

        <div class="mt-3 space-y-1 text-sm text-gray-600">
            <p><span class="font-medium text-gray-700">Duration:</span> {{ $course->duration }} {{ $course->duration === 1 ? 'week' : 'weeks' }}</p>
            <p><span class="font-medium text-gray-700">Fee:</span> {{ $course->formatted_fee }}</p>
        </div>
    </div>

    <div class="mt-4 pt-3 border-t border-gray-100 flex flex-wrap items-center gap-2">
        <a href="{{ route('courses.show', $course) }}"
           class="px-3 py-1.5 text-xs font-medium rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">
            View
        </a>
        @can('manage-course', $course)
            <a href="{{ route('courses.edit', $course) }}"
               class="px-3 py-1.5 text-xs font-medium rounded-md bg-blue-600 text-white hover:bg-blue-700">
                Edit
            </a>
            <button type="button"
                    data-id="{{ $course->id }}"
                    onclick="openDeleteModal(this)"
                    class="px-3 py-1.5 text-xs font-medium rounded-md bg-red-600 text-white hover:bg-red-700 cursor-pointer">
                Delete
            </button>
        @endcan
    </div>
</article>
