<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;

class StudentProfileController extends Controller
{
    // Show profile
    public function edit()
    {
        $student = Auth::guard('student')->user();
        return view('student.edit-profile', compact('student'));
    }

    // Update profile
    public function update(Request $request)
    {
        $student = Auth::guard('student')->user();

        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'nullable|string',
        ]);

        $student->update($request->only('name', 'email', 'phone'));

        return back()->with('success', 'Profile updated successfully!');
    }

    // Show password change form
    public function showChangePasswordForm()
    {
        return view('student.change-password');
    }

    // Update password
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|confirmed|min:6',
        ]);

        $student = Auth::guard('student')->user();

        if (!Hash::check($request->current_password, $student->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $student->password = Hash::make($request->password);
        $student->save();

        return back()->with('success', 'Password changed successfully!');
    }
}
