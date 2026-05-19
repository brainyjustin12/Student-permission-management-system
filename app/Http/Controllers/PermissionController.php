<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\StaffMember;
use App\Models\Student;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    private function requireLogin(Request $request)
    {
        if (!$request->session()->has('user_id')) {
            return redirect()->route('login')->with('error', 'Please login to manage permissions.');
        }

        return null;
    }

    public function index(Request $request)
    {
        if ($redirect = $this->requireLogin($request)) {
            return $redirect;
        }

        $permissions = Permission::with(['student', 'staffMember'])->orderBy('date', 'desc')->get();

        return view('permissions.index', [
            'permissions' => $permissions,
        ]);
    }

    public function create(Request $request)
    {
        if ($redirect = $this->requireLogin($request)) {
            return $redirect;
        }

        return view('permissions.create', [
            'students' => Student::orderBy('stu_first_name')->get(),
            'staffMembers' => StaffMember::orderBy('staff_names')->get(),
        ]);
    }

    public function store(Request $request)
    {
        if ($redirect = $this->requireLogin($request)) {
            return $redirect;
        }

        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'staff_member_id' => ['required', 'exists:staff_members,id'],
            'permission_name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:1000'],
            'date' => ['required', 'date'],
            'time' => ['required'],
        ]);

        Permission::create($data);

        return redirect()->route('permissions.index')->with('success', 'Permission request saved.');
    }

    public function edit(Request $request, Permission $permission)
    {
        if ($redirect = $this->requireLogin($request)) {
            return $redirect;
        }

        return view('permissions.edit', [
            'permission' => $permission,
            'students' => Student::orderBy('stu_first_name')->get(),
            'staffMembers' => StaffMember::orderBy('staff_names')->get(),
        ]);
    }

    public function update(Request $request, Permission $permission)
    {
        if ($redirect = $this->requireLogin($request)) {
            return $redirect;
        }

        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'staff_member_id' => ['required', 'exists:staff_members,id'],
            'permission_name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:1000'],
            'date' => ['required', 'date'],
            'time' => ['required'],
        ]);

        $permission->update($data);

        return redirect()->route('permissions.index')->with('success', 'Permission updated.');
    }

    public function destroy(Request $request, Permission $permission)
    {
        if ($redirect = $this->requireLogin($request)) {
            return $redirect;
        }

        $permission->delete();

        return redirect()->route('permissions.index')->with('success', 'Permission deleted.');
    }
}
