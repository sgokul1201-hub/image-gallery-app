<!DOCTYPE html>
<html>
<head>
    <title>View Image</title>
    <style>
        body { font-family: Arial; text-align: center; margin-top: 50px; }
        img { max-width: 80%; border-radius: 10px; box-shadow: 0 0 15px #666; }
        a { display: inline-block; margin-top: 20px; }
    </style>
</head>
<body>
    <h2>Full Size Image</h2>
    <img src="{{ asset('uploads/'.$image->filename) }}" alt="Full Image">
    <br>
    <a href="{{ url('/') }}">← Back to Gallery</a>
</body>
</html>
