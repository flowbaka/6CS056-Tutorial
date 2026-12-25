@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <div class="w-full max-w-xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('courses.index') }}" class="text-sm font-medium text-blue-600 hover:underline">&larr; Back to courses</a>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-bold text-gray-900">Create Course</h2>
            <p class="mt-1 mb-5 text-sm text-gray-500">Fields marked * are required.</p>

            <form method="POST" action="{{ route('courses.store') }}">
                @csrf
                @include('course._form', ['course' => $course, 'submitLabel' => 'Create Course'])
            </form>
        </div>
    </div>
@endsection
