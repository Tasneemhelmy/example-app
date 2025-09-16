<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Verify OTP</title>
</head>

<body>
    <h2>Verify Your Account</h2>
    @if(session('status'))
        <div style="color: green; margin-bottom: 10px;">
            {{ session('status') }}
        </div>
    @endif

    @if(session('demo_otp'))
        <div style="color: red; margin-bottom: 10px;">
            <strong>Your OTP (for testing): {{ session('demo_otp') }}</strong>
        </div>
    @endif


    @if ($errors->any())
        <div style="color: red; margin-bottom: 10px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('verify.submit') }}">
        @csrf
        <label for="otp">Enter OTP:</label>
        <input type="text" name="otp" id="otp" required>
        <button type="submit">Verify</button>
    </form>
</body>

</html>