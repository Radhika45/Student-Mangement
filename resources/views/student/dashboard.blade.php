<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
</head>
<body>
    <h1>Welcome, {{ Auth::guard('student')->user()->name }}</h1>

    <form method="POST" action="{{ route('student.logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>

    <h2>New Messages</h2>

    @php
        $studentId = Auth::guard('student')->id();
        $messages = App\Models\Message::whereNull('student_ids')
                    ->orWhereJsonContains('student_ids', $studentId)
                    ->get();
    @endphp

    <ul>
        @forelse($messages as $message)
            <li>
                <strong>{{ $message->title }}</strong><br>
                {{ $message->content }}<br>
                <em>From: {{ $message->teacher->name }}</em>
            </li>
        @empty
            <li>No messages available.</li>
        @endforelse
    </ul>
</body>
</html>
