@php
    return redirect()->route('home');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="0; url={{ route('home') }}">
    <title>SVARA — Redirecting...</title>
</head>
<body style="background:#0B0B12;color:#F8FAFC;font-family:sans-serif;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;">
    <p>Mengalihkan ke SVARA...</p>
</body>
</html>
