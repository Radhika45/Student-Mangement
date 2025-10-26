<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class TeacherMessageController extends Controller
{
    public function sendMessage(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
        ]);

        $student_ids = $request->student_ids ?? null;

        Message::create([
            'teacher_id' => Auth::guard('teacher')->id(),
            'title' => $request->title,
            'content' => $request->content,
            'student_ids' => $student_ids ? json_encode($student_ids) : null,
        ]);

        return back()->with('success', 'Message sent successfully!');
    }
}
