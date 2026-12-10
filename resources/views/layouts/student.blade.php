<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Student Dashboard')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: 'Segoe UI', sans-serif;
            color: #1e293b;
        }

        .student-navbar {
            background: #172554;
            padding: 16px 0;
            color: white;
        }

        .student-navbar h4 {
            margin: 0;
            font-weight: 700;
        }

        .main-content {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
            min-height: 75vh;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
            background: white;
            border-top: 1px solid #e2e8f0;
        }
    </style>

    @stack('styles')
</head>

<body>

    <nav class="student-navbar">
    <div class="container d-flex justify-content-between align-items-center">

        <div>
            <h4>Student Portal</h4>
            <small>Learn • Practice • Achieve</small>
        </div>

        <div class="d-flex align-items-center gap-3">

            <span class="text-white">
                {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="btn btn-danger btn-sm">
                    Logout
                </button>
            </form>

        </div>

    </div>
</nav>

    <main class="main-content">
        @yield('content')
    </main>

    <footer class="footer">
        © {{ date('Y') }} Student Portal. All Rights Reserved.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
