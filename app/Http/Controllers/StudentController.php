<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    private function requireLogin(Request $request)
    {
        if (!$request->session()->has('user_id')) {
            return redirect()->route('login')->with('error', 'Please login to access the student area.');
        }

        return null;
    }

    public function index(Request $request)
    {
        if ($redirect = $this->requireLogin($request)) {
            return $redirect;
        }

        $students = Student::orderBy('id', 'desc')->get();

        return view('students.index', [
            'students' => $students,
        ]);
    }

    public function create(Request $request)
    {
        if ($redirect = $this->requireLogin($request)) {
            return $redirect;
        }

        return view('students.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->requireLogin($request)) {
            return $redirect;
        }

        $data = $request->validate([
            'stu_first_name' => ['required', 'string', 'max:100'],
            'stu_last_name' => ['required', 'string', 'max:100'],
            'gender' => ['required', 'in:Male,Female,Other'],
            'trade' => ['required', 'string', 'max:100'],
            'class_name' => ['required', 'string', 'max:100'],
            'level' => ['required', 'string', 'max:100'],
        ]);

        Student::create($data);

        return redirect()->route('students.index')->with('success', 'Student record has been saved.');
    }
}
