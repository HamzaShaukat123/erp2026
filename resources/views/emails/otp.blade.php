<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login OTP</title>
</head>
<body>
    <p>Your OTP is: <strong>{{ $details['otp'] }}</strong></p>
    <p>User: <strong>{{ $details['username'] }}</strong></p>
    <p>Browser: <strong>{{ $details['browser'] ?? 'Unknown' }} (Version: {{ $details['version'] ?? 'Unknown' }})</strong></p>
    <p>IP Address: <strong>{{ $details['ip'] ?? 'Unknown' }}</strong></p>
    <p>City: <strong>{{ $details['city'] ?? 'Unknown' }}</strong></p>
    <p>Region: <strong>{{ $details['region'] ?? 'Unknown' }}</strong></p>
    <p>Country: <strong>{{ $details['country'] ?? 'Unknown' }}</strong></p>
    <p>Location: <strong>{{ $details['location'] ?? 'Unknown' }}</strong></p>
    <p>This OTP will expire after 10 minutes.</p>
</body>
</html>