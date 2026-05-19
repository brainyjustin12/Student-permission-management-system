@extends('layouts.app')

@section('content')
<div class="mb-8 space-y-3">
    <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-cyan-600">Permission Management</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-950">Permission Requests</h1>
                <p class="text-slate-500">Review, edit, or delete permission records.</p>
            </div>
            <a href="{{ route('permissions.create') }}" class="primary-button">New Permission</a>
        </div>
    </div>
</div>

<div class="table-panel overflow-x-auto">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Permission Name</th>
                <th>Student</th>
                <th>Staff Approver</th>
                <th>Description</th>
                <th>Date</th>
                <th>Time</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($permissions as $permission)
            <tr>
                <td>{{ $permission->id }}</td>
                <td>{{ $permission->permission_name }}</td>
                <td>{{ optional($permission->student)->full_name }}</td>
                <td>{{ optional($permission->staffMember)->staff_names }}</td>
                <td>{{ $permission->description }}</td>
                <td>{{ $permission->date->format('Y-m-d') }}</td>
                <td>{{ $permission->time }}</td>
                <td>
                    <div class="flex gap-2">
                        <a href="{{ route('permissions.edit', $permission) }}" class="secondary-button text-xs">Edit</a>
                        <form method="post" action="{{ route('permissions.destroy', $permission) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center justify-center rounded-full border border-rose-300 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-100" onclick="return confirm('Delete this permission?')">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center py-8 text-slate-500">No permission requests yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
