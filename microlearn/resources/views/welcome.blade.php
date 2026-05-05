<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Knowlio</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f9fafb;
            min-height: 100vh;
        }

        .auth-links {
            position: absolute;
            top: 24px;
            right: 32px;
        }

        .auth-links a {
            margin-left: 16px;
            color: #374151;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .auth-links a:hover {
            color: #111827;
        }

        .page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            text-align: center;
        }

        .logo {
            width: 320px;
            max-width: 80vw;
            height: auto;
        }

        .tagline {
            margin-top: 24px;
            color: #4b5563;
            font-size: 18px;
        }
    </style>
</head>

<body>
    @if (Route::has('login'))
        <div class="auth-links">
            @auth
                <a href="{{ url('/dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Log in</a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}">Register</a>
                @endif
            @endauth
        </div>
    @endif

    <main class="page">
        <div>
            <img src="{{ asset('images/knowlio-logo.png') }}"
                 alt="Knowlio logo"
                 class="logo">

            <p class="tagline">
                Micro-learning quizzes for focused revision.
            </p>
        </div>
    </main>
</body>
</html>