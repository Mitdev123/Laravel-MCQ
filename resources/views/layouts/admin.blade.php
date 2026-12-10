
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MCQ System - Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
        }

        .sidebar {
            background: #192538;
            min-height: 100vh;
            color: white;
            padding: 20px 10px;
        }

        .sidebar a {
            display: block;
            padding: 13px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .sidebar a:hover {
            background: #34445d;
        }

        .main-content {
            padding: 30px;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-2 sidebar">
            <h4>MCQ SYSTEM</h4>

            <hr>

            <a href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <a href="#">
                <i class="bi bi-book"></i> Subjects
            </a>

            <a href="{{ route('admin.questions.index') }}">
                <i class="bi bi-question-circle"></i> Questions
            </a>

            <a href="{{ route('admin.exams.index') }}">
                <i class="bi bi-pencil-square"></i> Exams
            </a>

            <hr>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-light w-100">
                    Logout
                </button>
            </form>
        </div>

        <div class="col-md-10 main-content">

            @yield('content')

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

@stack('scripts')

</body>
</html>
