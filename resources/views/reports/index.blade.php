@extends('layouts.app')

@section('content')
<div class="mb-8 space-y-3">
    <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-cyan-600">Reports</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-950">Approved Permission Report</h1>
            <p class="text-slate-500">See all permissions that were approved by a staff member.</p>
        </div>
    </div>
</div>

<div class="card-panel mb-8">
    <form method="get" action="{{ route('reports.index') }}" class="flex flex-col gap-3 md:flex-row md:items-end">
        <div class="flex-1">
            <label class="block text-sm font-semibold text-slate-700 mb-2">Filter by Staff Member</label>
            <select name="staff_member_id" class="input-field">
                <option value="">Show all staff</option>
                @foreach($staffMembers as $staff)
                <option value="{{ $staff->id }}" {{ $selectedStaffId == $staff->id ? 'selected' : '' }}>{{ $staff->staff_names }} - {{ $staff->position }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="primary-button">Show report</button>
    </form>
</div>

<div class="table-panel overflow-x-auto">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Staff Name</th>
                <th>Position</th>
                <th>Permission Name</th>
                <th>Student Name</th>
                <th>Description</th>
                <th>Date</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            @forelse($permissions as $permission)
            <tr>
                <td>{{ $permission->id }}</td>
                <td>{{ optional($permission->staffMember)->staff_names }}</td>
                <td>{{ optional($permission->staffMember)->position }}</td>
                <td>{{ $permission->permission_name }}</td>
                <td>{{ optional($permission->student)->full_name }}</td>
                <td>{{ $permission->description }}</td>
                <td>{{ $permission->date->format('Y-m-d') }}</td>
                <td>{{ $permission->time }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center py-8 text-slate-500">No permissions found for this report.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
