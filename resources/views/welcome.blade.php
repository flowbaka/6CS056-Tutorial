@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="max-w-3xl space-y-6">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <h2 class="text-2xl font-bold text-gray-900">Student and Course Management</h2>
            <p class="mt-2 text-sm text-gray-600">Use the shortcuts below to view and manage students and courses.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <a href="{{ route('students.index') }}"
               class="block bg-white border border-gray-200 rounded-lg shadow-sm p-5 hover:border-blue-400 transition">
                <h3 class="text-lg font-semibold text-gray-900">Manage Students</h3>
                <p class="mt-1 text-sm text-gray-600">View, search, add, edit, and remove student records.</p>
            </a>
            <a href="{{ route('courses.index') }}"
               class="block bg-white border border-gray-200 rounded-lg shadow-sm p-5 hover:border-blue-400 transition">
                <h3 class="text-lg font-semibold text-gray-900">Manage Courses</h3>
                <p class="mt-1 text-sm text-gray-600">View, search, create, and update available courses.</p>
            </a>
        </div>
    </div>
@endsection
