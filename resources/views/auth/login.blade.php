@extends('layouts.app')

@section('content')
<div class="grid min-h-[calc(100vh-7rem)] place-items-center py-10">
    <div class="w-full max-w-xl">
        <div class="card-panel">
            <div class="mb-8 space-y-2">
                <p class="text-sm uppercase tracking-[0.35em] text-cyan-600">Welcome back</p>
                <h1 class="text-3xl font-semibold text-slate-950">Login to SPMS</h1>
                <p class="max-w-xl text-slate-500">Use your account credentials to access the student permission system.</p>
            </div>

            <form method="post" action="{{ route('login.post') }}" class="space-y-5">
                @csrf
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-700">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="input-field" required>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-700">Password</label>
                    <input type="password" name="password" class="input-field" required>
                </div>

                <button type="submit" class="primary-button">Login</button>
            </form>

            <p class="mt-5 text-sm text-slate-500">New student? <a href="{{ route('register') }}" class="font-semibold text-sky-600 hover:text-sky-700">Create your student account</a>.</p>
        </div>
    </div>
</div>
@endsection
