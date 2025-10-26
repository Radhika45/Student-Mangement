<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Teacher;

class TeacherProfileController extends Controller
{
    // Show profile
    public function edit()
    {
        $teacher = Auth::guard('teacher')->user();
        return view('teacher.edit-profile', compact('teacher'));
    }

    // Update profile
    public function update(Request $request)
    {
        $teacher = Auth::guard('teacher')->user();

        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'phone' => 'nullable|string',
        ]);

        $teacher->update($request->only('name', 'email', 'phone'));

        return back()->with('success', 'Profile updated successfully!');
    }

    // Show password change form
    public function showChangePasswordForm()
    {
        return view('teacher.change-password');
    }

    // Update password
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|confirmed|min:6',
        ]);

        $teacher = Auth::guard('teacher')->user();

        if (!Hash::check($request->current_password, $teacher->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $teacher->password = Hash::make($request->password);
        $teacher->save();

        return back()->with('success', 'Password changed successfully!');
    }
}
