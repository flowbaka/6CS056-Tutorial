@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Courses</h2>
            <p class="text-sm text-gray-600 mt-1">Browse and manage available courses.</p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition">
            Create Course
        </a>
    </div>

    <div class="mb-6">
        <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search Courses</label>
        <input type="search" id="search" maxlength="255" value="{{ request('search') }}"
               placeholder="Search by course name or difficulty..."
               class="w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
    </div>

    <div id="course-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse ($courses as $course)
            <x-course-card :course="$course" />
        @empty
            <div class="col-span-full rounded-lg border border-gray-200 bg-white p-8 text-center text-sm text-gray-500">
                No courses found.
            </div>
        @endforelse
    </div>

    @include('partials.pager', ['records' => $courses])

    <x-modal id="course-modal" />
@endsection

@push('scripts')
    <script src="{{ asset('js/courses.js') }}"></script>
@endpush
