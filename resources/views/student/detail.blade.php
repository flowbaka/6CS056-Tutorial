@extends('layouts.app')

@section('title', $student->name)

@section('content')
    <div class="w-full max-w-3xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('students.index') }}" class="text-sm font-medium text-blue-600 hover:underline">&larr; Back to students</a>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between pb-4 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-gray-900">{{ $student->name }}</h2>

                @can('manage-student', $student)
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('students.edit', $student) }}"
                           class="px-3 py-1.5 text-sm font-medium rounded-md bg-blue-600 text-white hover:bg-blue-700 transition">
                            Edit student
                        </a>
                        @include('partials.delete-form', ['action' => route('students.destroy', $student), 'confirmation' => 'Delete this student?', 'label' => 'Delete student ' . $student->name])
                    </div>
                @endcan
            </div>

            <dl class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="text-sm font-medium text-gray-900">
                    <dt class="font-normal text-gray-500 mb-1">ID</dt>
                    <dd>{{ $student->id }}</dd>
                </div>
                <div class="text-sm font-medium text-gray-900">
                    <dt class="font-normal text-gray-500 mb-1">Age</dt>
                    <dd>{{ $student->age ?? 'Not available' }}</dd>
                </div>
                <div class="text-sm font-medium text-gray-900 break-all">
                    <dt class="font-normal text-gray-500 mb-1">Email</dt>
                    <dd>{{ $student->email }}</dd>
                </div>
                <div class="text-sm font-medium text-gray-900">
                    <dt class="font-normal text-gray-500 mb-1">Phone</dt>
                    <dd>{{ $student->phone }}</dd>
                </div>
                <div class="md:col-span-2 text-sm font-medium text-gray-900 whitespace-pre-line break-words">
                    <dt class="font-normal text-gray-500 mb-1">Address</dt>
                    <dd>{{ $student->address ?? 'Not provided' }}</dd>
                </div>
                <div class="text-sm font-medium text-gray-900">
                    <dt class="font-normal text-gray-500 mb-1">Date of birth</dt>
                    <dd>{{ $student->formatted_date_of_birth }}</dd>
                </div>
                <div class="text-sm font-medium text-gray-900">
                    <dt class="font-normal text-gray-500 mb-1">Created at</dt>
                    <dd>{{ $student->created_at->format('j M Y, H:i') }}</dd>
                </div>
                <div class="text-sm font-medium text-gray-900">
                    <dt class="font-normal text-gray-500 mb-1">Updated at</dt>
                    <dd>{{ $student->updated_at->format('j M Y, H:i') }}</dd>
                </div>
            </dl>
        </div>
    </div>
@endsection
