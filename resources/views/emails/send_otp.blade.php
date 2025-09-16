<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Verify Your Email</title>
</head>

<body>
    <h2>Hello {{ $name }}</h2>
    <p>Your verification code is: <strong>{{ $otp }}</strong></p>
    <p>This code is valid for 10 minutes only.</p>
    <p>If you did not request this code, please ignore this email.</p>
</body>

</html>