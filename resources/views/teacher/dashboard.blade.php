<!DOCTYPE html>
<html>
<head>
    <title>Teacher Dashboard</title>
</head>
<body>
    <h1>Welcome, {{ Auth::guard('teacher')->user()->name }}</h1>

    <form method="POST" action="{{ route('teacher.logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>

    <h2>All Students</h2>
    <ul>
        @foreach(App\Models\Student::all() as $student)
            <li>{{ $student->name }} - {{ $student->email }}</li>
        @endforeach
    </ul>

    <h2>Send Message</h2>
    <form method="POST" action="{{ route('teacher.message.send') }}">
        @csrf
        <div>
            <label>Title:</label>
            <input type="text" name="title" required>
        </div>
        <div>
            <label>Content:</label>
            <textarea name="content" required></textarea>
        </div>
        <div>
            <label>Select Students (optional for targeted message):</label>
            <select name="student_ids[]" multiple>
                @foreach(App\Models\Student::all() as $student)
                    <option value="{{ $student->id }}">{{ $student->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="submit">Send Message</button>
        </div>
    </form>
</body>
</html>
