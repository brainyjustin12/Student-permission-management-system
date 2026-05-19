@extends('layouts.app')

@section('content')
<div class="mb-8 space-y-3">
    <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-cyan-600">Student Records</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-950">Students</h1>
                <p class="text-slate-500">All student details are stored here.</p>
            </div>
            <a href="{{ route('students.create') }}" class="primary-button">Add Student</a>
        </div>
    </div>
</div>

<div class="table-panel">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Trade</th>
                <th>Class</th>
                <th>Level</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->full_name }}</td>
                <td>{{ $student->gender }}</td>
                <td>{{ $student->trade }}</td>
                <td>{{ $student->class_name }}</td>
                <td>{{ $student->level }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-8 text-slate-500">No students found yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
