<h2>Edit Profile</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('teacher.profile.update') }}">
    @csrf
    <input type="text" name="name" value="{{ $teacher->name }}" required>
    <input type="email" name="email" value="{{ $teacher->email }}" required>
    <input type="text" name="phone" value="{{ $teacher->phone }}">
    <button type="submit">Update Profile</button>
</form>
