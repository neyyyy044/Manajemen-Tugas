<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Manajemen Tugas</title>
    <style>
        body { font-family: sans-serif; background: #f3f3f5; margin: 0; }
        .navbar {
            background: #14080a; color: #fff; padding: 14px 28px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .navbar span { color: #ff3b57; font-weight: 600; }
        .logout {
            background: #c8102e; color: #fff; border: none;
            padding: 8px 18px; border-radius: 8px; cursor: pointer;
        }
        .container { max-width: 900px; margin: 32px auto; padding: 0 20px; }
        .card {
            background: #fff; border-radius: 14px; padding: 24px;
            box-shadow: 0 6px 20px rgba(0,0,0,.08);
        }
    </style>
</head>
<body>

    <div class="navbar">
        <div>Manajemen <span>Tugas</span></div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout">Logout</button>
        </form>
    </div>

    <div class="container">
        <div class="card">
            <h2>Halo, {{ $user->name }}!</h2>
            <p>Kamu punya {{ $tasks->count() }} tugas.</p>
        </div>
    </div>

</body>
</html>
