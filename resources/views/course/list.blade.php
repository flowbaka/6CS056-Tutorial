@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1>Courses</h1>
    <p><a href="{{ route('courses.create') }}">Create Course</a></p>

    <div class="search-bar">
        <label for="search">Search Courses</label>
        <input type="search" id="search" maxlength="255" value="{{ request('search') }}" placeholder="Search by course name or difficulty...">
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Duration</th>
                    <th scope="col">Fee</th>
                    <th scope="col">Difficulty</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody id="course-table-body">
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }} {{ $course->duration === 1 ? 'week' : 'weeks' }}</td>
                        <td>{{ $course->formatted_fee }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                        <td>
                            <a href="{{ route('courses.show', $course) }}">View</a>
                            @can('manage-course', $course)
                                <a href="{{ route('courses.edit', $course) }}">Edit</a>
                                <button type="button" class="btn-danger" data-id="{{ $course->id }}" onclick="openDeleteModal(this)">Delete</button>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No courses found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('partials.pager', ['records' => $courses])

    <x-modal id="course-modal" />
@endsection

@push('scripts')
    <script src="{{ asset('js/courses.js') }}"></script>
@endpush
