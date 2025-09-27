<!DOCTYPE html>
<html>

<head>
    <title>Password Reset OTP</title>
</head>

<body>
    <h1>Password Reset OTP</h1>
    <p>Hello {{ $user->name }},</p>
    <p>We received a request to reset your password. Please use the following OTP to proceed with resetting your
        password:</p>
    <h2>{{ $otp }}</h2>
    <p>This OTP is valid for a limited time. If you did not request a password reset, please ignore this email.</p>
    <p>Thank you,</p>
    <p>{{ config('app.name') }}</p>
</body>

</html>