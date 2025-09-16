<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>
<h1>Welcome, {{ Auth::user()->name }} you are {{ Auth::user()->role }}🎉</h1>
<p>You are logged in successfully.</p>
<a href="{{ route('admin.dashboard') }}">Go to Admin Dashboard</a>
</form>
</body>
</html>
