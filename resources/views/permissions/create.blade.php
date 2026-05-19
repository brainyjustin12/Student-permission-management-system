@extends('layouts.app')

@section('content')
<div class="max-w-3xl">
    <div class="card-panel">
        <div class="mb-6 space-y-2">
            <p class="text-sm uppercase tracking-[0.3em] text-cyan-600">New Record</p>
            <h1 class="text-3xl font-semibold text-slate-950">Create Permission</h1>
        </div>

        <form method="post" action="{{ route('permissions.store') }}" class="grid gap-6">
            @csrf
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-slate-700">Permission Name</label>
                <input type="text" name="permission_name" value="{{ old('permission_name') }}" class="input-field" required>
            </div>
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-slate-700">Student</label>
                <select name="student_id" class="input-field" required>
                    <option value="">Choose a student</option>
                    @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>{{ $student->full_name }} ({{ $student->class_name }})</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-slate-700">Approving Staff</label>
                <select name="staff_member_id" class="input-field" required>
                    <option value="">Choose staff member</option>
                    @foreach($staffMembers as $staff)
                    <option value="{{ $staff->id }}" {{ old('staff_member_id') == $staff->id ? 'selected' : '' }}>{{ $staff->staff_names }} - {{ $staff->position }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-slate-700">Description</label>
                <textarea name="description" class="input-field" rows="4" required>{{ old('description') }}</textarea>
            </div>
            <div class="grid gap-6 md:grid-cols-2">
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-700">Date</label>
                    <input type="date" name="date" value="{{ old('date') }}" class="input-field" required>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-700">Time</label>
                    <input type="time" name="time" value="{{ old('time') }}" class="input-field" required>
                </div>
            </div>

            <button type="submit" class="primary-button">Save Permission</button>
        </form>
    </div>
</div>
@endsection
