@extends('layouts.app')

@section('content')
<div class="grid min-h-[calc(100vh-7rem)] place-items-center py-10">
    <div class="w-full max-w-3xl">
        <div class="card-panel">
            <div class="mb-8 grid gap-4 rounded-[24px] bg-slate-950/5 p-6">
                <div>
                    <p class="text-sm uppercase tracking-[0.35em] text-cyan-600">Create account</p>
                    <h1 class="mt-2 text-3xl font-semibold text-slate-950">Student Registration</h1>
                </div>
                <p class="text-slate-500">Fill in your details and create a secure student account for SPMS.</p>
            </div>

            <form method="post" action="{{ route('register.post') }}" class="grid gap-6">
                @csrf
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-slate-700">First Name</label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}" class="input-field" required>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-slate-700">Last Name</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" class="input-field" required>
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

                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-700">Email</label>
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

                <div class="flex flex-col items-start gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <button type="submit" class="primary-button">Create Account</button>
                    <p class="text-sm text-slate-500">Already registered? <a href="{{ route('login') }}" class="font-semibold text-sky-600 hover:text-sky-700">Login here</a>.</p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
