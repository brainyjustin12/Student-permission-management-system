@extends('layouts.app')

@section('content')
<div class="max-w-3xl">
    <div class="card-panel">
        <div class="mb-6 space-y-2">
            <p class="text-sm uppercase tracking-[0.3em] text-cyan-600">Add Record</p>
            <h1 class="text-3xl font-semibold text-slate-950">New Student</h1>
        </div>

        <form method="post" action="{{ route('students.store') }}" class="grid gap-6">
            @csrf
            <div class="grid gap-6 md:grid-cols-2">
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-700">First Name</label>
                    <input type="text" name="stu_first_name" value="{{ old('stu_first_name') }}" class="input-field" required>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-700">Last Name</label>
                    <input type="text" name="stu_last_name" value="{{ old('stu_last_name') }}" class="input-field" required>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-700">Gender</label>
                    <select name="gender" class="input-field" required>
                        <option value="">Choose...</option>
                        <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                        <option value="Other" {{ old('gender') === 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-700">Trade</label>
                    <input type="text" name="trade" value="{{ old('trade') }}" class="input-field" required>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-700">Class Name</label>
                    <input type="text" name="class_name" value="{{ old('class_name') }}" class="input-field" required>
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-semibold text-slate-700">Level</label>
                <input type="text" name="level" value="{{ old('level') }}" class="input-field" required>
            </div>

            <button type="submit" class="primary-button">Save Student</button>
        </form>
    </div>
</div>
@endsection
