<?php

namespace App\Http\Controllers;

use App\Models\StaffMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffMemberController extends Controller
{
    private function requireAdmin(Request $request)
    {
        if ($request->session()->get('user_role') !== 'admin') {
            return redirect()->route('students.index')->with('error', 'Only admin can manage staff members.');
        }

        return null;
    }

    public function index(Request $request)
    {
        if ($redirect = $this->requireAdmin($request)) {
            return $redirect;
        }

        $staffMembers = StaffMember::orderBy('id', 'desc')->get();

        return view('staff_members.index', [
            'staffMembers' => $staffMembers,
        ]);
    }

    public function create(Request $request)
    {
        if ($redirect = $this->requireAdmin($request)) {
            return $redirect;
        }

        return view('staff_members.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->requireAdmin($request)) {
            return $redirect;
        }

        $data = $request->validate([
            'staff_names' => ['required', 'string', 'max:150'],
            'position' => ['required', 'string', 'max:100'],
            'telephone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        StaffMember::create([
            'staff_names' => $data['staff_names'],
            'position' => $data['position'],
            'telephone' => $data['telephone'],
        ]);

        User::create([
            'name' => $data['staff_names'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'staff',
        ]);

        return redirect()->route('staff_members.index')->with('success', 'Staff member added and login created.');
    }
}
