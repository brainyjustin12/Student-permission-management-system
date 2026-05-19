@extends('layouts.app')

@section('content')
<div class="mb-8 space-y-3">
    <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-cyan-600">Staff Management</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-950">Staff Members</h1>
                <p class="text-slate-500">Admin can add staff members and give them login access.</p>
            </div>
            <a href="{{ route('staff_members.create') }}" class="primary-button">Add Staff Member</a>
        </div>
    </div>
</div>

<div class="table-panel">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Position</th>
                <th>Telephone</th>
            </tr>
        </thead>
        <tbody>
            @forelse($staffMembers as $staff)
            <tr>
                <td>{{ $staff->id }}</td>
                <td>{{ $staff->staff_names }}</td>
                <td>{{ $staff->position }}</td>
                <td>{{ $staff->telephone }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center py-8 text-slate-500">No staff members yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
