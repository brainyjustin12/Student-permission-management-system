<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\StaffMember;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function requireLogin(Request $request)
    {
        if (!$request->session()->has('user_id')) {
            return redirect()->route('login')->with('error', 'Please login to view reports.');
        }

        return null;
    }

    public function index(Request $request)
    {
        if ($redirect = $this->requireLogin($request)) {
            return $redirect;
        }

        $staffMembers = StaffMember::orderBy('staff_names')->get();
        $selectedStaffId = $request->query('staff_member_id');
        $permissions = Permission::with(['student', 'staffMember'])->orderBy('date', 'desc');

        if ($selectedStaffId) {
            $permissions->where('staff_member_id', $selectedStaffId);
        }

        return view('reports.index', [
            'staffMembers' => $staffMembers,
            'permissions' => $permissions->get(),
            'selectedStaffId' => $selectedStaffId,
        ]);
    }
}
