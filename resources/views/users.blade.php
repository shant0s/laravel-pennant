<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Table</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
        }

        /* Navigation Bar */
        .navbar {
            background-color: #2c3e50;
            padding: 0 30px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            color: #fff;
            font-size: 22px;
            font-weight: bold;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 20px;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            padding: 8px 12px;
            border-radius: 4px;
            transition: background-color 0.2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            background-color: #34495e;
        }

        h1 {
            color: #333;
            font-size: 2.5rem;
        }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="logo">Laravel Pennant</div>

    <ul class="nav-links">
        <li><a href="/">Home</a></li>
        <li><a href="/users" class="active">Users</a></li>
        @feature('new-url')
            <li><a href="/new-url">Test URL</a></li>
        @else
            <li><a href="/old-url">Test URL</a></li>
        @endfeature
    </ul>
</nav>
<div class="container">
    <h1>Users</h1>

    <div class="top-actions">
        <a href="{{ url('/') }}" class="btn btn-back">← Back</a>
    </div>

    <table class="table" border="1">
        <thead>
        <tr>
            <th>SN</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
        </thead>

        <tbody>
        @forelse($users as $user)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->is_admin === 1 ? 'Admin' : 'User' }}</td>
                <td>{{ $user->created_at }}</td>
                <td>
                    <button class="btn btn-edit">Edit</button>
                    <button class="btn btn-delete">Delete</button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">No users found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
