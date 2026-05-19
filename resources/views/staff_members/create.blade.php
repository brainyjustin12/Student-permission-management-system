@extends('layouts.app')

@section('content')
<div class="max-w-3xl">
    <div class="card-panel">
        <div class="mb-6 space-y-2">
            <p class="text-sm uppercase tracking-[0.3em] text-cyan-600">Add Record</p>
            <h1 class="text-3xl font-semibold text-slate-950">New Staff Member</h1>
        </div>

        <form method="post" action="{{ route('staff_members.store') }}" class="grid gap-6">
            @csrf
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-slate-700">Full Name</label>
                <input type="text" name="staff_names" value="{{ old('staff_names') }}" class="input-field" required>
            </div>
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-slate-700">Position</label>
                <input type="text" name="position" value="{{ old('position') }}" class="input-field" required>
            </div>
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-slate-700">Telephone</label>
                <input type="text" name="telephone" value="{{ old('telephone') }}" class="input-field" required>
            </div>
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-slate-700">Login Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="input-field" required>
            </div>
            <div class="grid gap-6 md:grid-cols-2">
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-700">Password</label>
                    <input type="password" name="password" class="input-field" required>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-700">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="input-field" required>
                </div>
            </div>

            <button type="submit" class="primary-button">Create Staff Account</button>
        </form>
    </div>
</div>
@endsection
