<h2>Change Password</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('teacher.password.update') }}">
    @csrf
    <input type="password" name="current_password" placeholder="Current Password" required>
    <input type="password" name="password" placeholder="New Password" required>
    <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
    <button type="submit">Change Password</button>
</form>
