<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPMS - Student Permission Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-900">
    <nav class="sticky top-0 z-50 border-b border-slate-200/70 bg-slate-950/95 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('students.index') }}" class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-3xl bg-gradient-to-br from-cyan-500 to-blue-600 text-lg font-extrabold text-white shadow-lg shadow-cyan-500/20">SP</div>
                <div class="flex flex-col leading-tight">
                    <span class="text-base font-bold uppercase tracking-[0.2em] text-white">SPMS</span>
                    <span class="text-xs text-slate-300">Student Permission</span>
                </div>
            </a>

            <button type="button" class="inline-flex items-center gap-2 rounded-2xl border border-slate-700 bg-slate-900/80 px-4 py-2 text-sm font-semibold text-white md:hidden" onclick="document.getElementById('navMenu').classList.toggle('hidden')">
                Menu
                <span class="text-slate-400">▾</span>
            </button>

            <div id="navMenu" class="hidden w-full flex-col gap-2 md:flex md:w-auto md:flex-row md:items-center">
                <div class="flex flex-col gap-1 rounded-3xl bg-slate-900/95 p-4 shadow-xl shadow-slate-950/15 md:flex-row md:bg-transparent md:p-0 md:shadow-none">
                    @if(session('user_id'))
                    <a class="pill-link {{ request()->routeIs('students.*') ? 'text-white bg-sky-600 shadow-sm shadow-sky-500/20' : 'text-slate-200 hover:text-white' }}" href="{{ route('students.index') }}">Student</a>
                    @if(session('user_role') === 'admin')
                    <a class="pill-link {{ request()->routeIs('staff_members.*') ? 'text-white bg-sky-600 shadow-sm shadow-sky-500/20' : 'text-slate-200 hover:text-white' }}" href="{{ route('staff_members.index') }}">Staff Member</a>
                    @endif
                    <a class="pill-link {{ request()->routeIs('permissions.*') ? 'text-white bg-sky-600 shadow-sm shadow-sky-500/20' : 'text-slate-200 hover:text-white' }}" href="{{ route('permissions.index') }}">Permission</a>
                    <a class="pill-link {{ request()->routeIs('reports.*') ? 'text-white bg-sky-600 shadow-sm shadow-sky-500/20' : 'text-slate-200 hover:text-white' }}" href="{{ route('reports.index') }}">Report</a>
                    @endif
                </div>

                <div class="flex flex-col gap-3 rounded-3xl bg-slate-900/95 p-4 shadow-xl shadow-slate-950/15 md:ml-4 md:flex-row md:bg-transparent md:p-0 md:shadow-none">
                    @if(session('user_id'))
                    <span class="text-sm font-medium text-slate-300 md:ml-2">Hi, {{ session('user_name') }}</span>
                    <form method="post" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="primary-button">Logout</button>
                    </form>
                    @else
                    <a class="pill-link {{ request()->routeIs('login') ? 'text-white bg-sky-600 shadow-sm shadow-sky-500/20' : 'text-slate-200 hover:text-white' }}" href="{{ route('login') }}">Login</a>
                    <a class="pill-link {{ request()->routeIs('register') ? 'text-white bg-sky-600 shadow-sm shadow-sky-500/20' : 'text-slate-200 hover:text-white' }}" href="{{ route('register') }}">Register</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        @if(session('success'))
        <div class="mb-6 rounded-[28px] border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-900 shadow-sm">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="mb-6 rounded-[28px] border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-900 shadow-sm">{{ session('error') }}</div>
        @endif
        @if($errors->any())
        <div class="mb-6 rounded-[28px] border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-900 shadow-sm">
            <ul class="list-disc space-y-2 pl-5">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')
    </main>
</body>

</html>
