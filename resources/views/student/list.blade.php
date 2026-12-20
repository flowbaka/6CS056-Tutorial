@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>
    <p><a href="{{ route('students.create') }}">Create Student</a></p>

    <div class="search-bar">
        <label for="search">Search Students</label>
        <input type="search" id="search" maxlength="255" value="{{ request('search') }}" placeholder="Search by name, email, or phone...">
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body">
                @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>
                            <a href="{{ route('students.show', $student) }}">View</a>
                            @can('manage-student', $student)
                                <a href="{{ route('students.edit', $student) }}">Edit</a>
                                <button type="button" class="btn-danger" data-id="{{ $student->id }}" onclick="openDeleteModal(this)">Delete</button>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No students found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('partials.pager', ['records' => $students])

    <x-modal id="student-modal" />
@endsection

@push('scripts')
    <script src="{{ asset('js/students.js') }}"></script>
@endpush
