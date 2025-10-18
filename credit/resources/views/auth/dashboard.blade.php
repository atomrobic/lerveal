<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .container { width: 600px; margin: 100px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px #ccc; text-align: center; }
        a { text-decoration: none; color: #fff; background: #dc3545; padding: 10px 20px; border-radius: 5px; }
        a:hover { background: #c82333; }
    </style>
</head>
<body>
<div class="container">
    <h1>Welcome, {{ Auth::user()->name }}!</h1>
    <p>You are logged in.</p>
    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</div>
</body>
</html>
