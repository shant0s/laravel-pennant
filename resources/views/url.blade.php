<!DOCTYPE html>
<html>
    <head>
        <title>Laravel Pennant</title>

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

            /* Center Content */
            .content {
                height: calc(100vh - 60px);
                display: flex;
                justify-content: center;
                align-items: center;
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
                <li><a href="/" class="active">Home</a></li>
                <li><a href="/users">Users</a></li>
                @feature('new-url')
                    <li><a href="/new-url">Test URL</a></li>
                @else
                    <li><a href="/old-url">Test URL</a></li>
                @endfeature
            </ul>
        </nav>

        <div class="content">
            @feature('new-url')
                <h1>This is new url</h1>
            @else
                <h1>This is old url</h1>
            @endfeature
        </div>

    </body>
</html>
