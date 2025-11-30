<!DOCTYPE html>
<html>
<head>
    <title>Contact us new email</title>
</head>
<body>
    <h2>{{ $data['company'] }}</h2>
    <p><strong>Name:</strong> {{ $data['username'] }}</p>
    <p><strong>Email:</strong> {{ $data['email'] }}</p>
    <p><strong>Phone:</strong> {{ $data['phone'] }}</p>
    <p><strong>Company:</strong> {{ $data['company'] }}</p>
    <p><strong>Subject:</strong> {{ $data['subject'] }}</p>
    <p><strong>Message:</strong></p>
    <p>{{ $data['message'] }}</p>
</body>
</html>
