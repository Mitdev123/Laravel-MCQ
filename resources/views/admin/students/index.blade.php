
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #263445;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #172554;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 18px;
        }

        .sidebar h2 {
            font-size: 23px;
            margin-bottom: 40px;
            padding-left: 10px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 14px 16px;
            margin-bottom: 8px;
            border-radius: 8px;
            font-size: 15px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 28px;
            color: #172554;
        }

        .topbar p {
            color: #64748b;
            margin-top: 7px;
        }

        .admin {
            background: white;
            padding: 11px 18px;
            border-radius: 8px;
            font-weight: 600;
            box-shadow: 0 2px 8px #0000000d;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 15px #00000008;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .card-header h2 {
            font-size: 20px;
            color: #172554;
        }

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .search {
            padding: 11px 14px;
            border: 1px solid #dbe2ea;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
        }

        .search:focus {
            border-color: #2563eb;
        }

        .add-btn {
            background: #2563eb;
            color: white;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .add-btn:hover {
            background: #1d4ed8;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background: #f1f5f9;
        }

        th {
            padding: 16px;
            color: #475569;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        td {
            padding: 17px 16px;
            border-bottom: 1px solid #edf0f4;
            font-size: 14px;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .student-name {
            font-weight: 600;
            color: #1e293b;
        }

        .empty-state {
            text-align: center;
            padding: 55px 15px;
            color: #64748b;
        }

        .empty-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .empty-state h3 {
            color: #334155;
            margin-bottom: 8px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #94a3b8;
            font-size: 13px;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 15px;
            }

            .sidebar h2 {
                margin-bottom: 15px;
            }

            .sidebar a {
                display: inline-block;
                margin: 3px;
                padding: 10px;
            }

            .main {
                margin-left: 0;
                padding: 20px 14px;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }

            .card {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>⚡ Admin Panel</h2>

        <a href="#">Dashboard</a>
        <a href="#" class="active">👨‍🎓 Students</a>
        <a href="#">📝 Exams</a>
        <a href="#">❓ Questions</a>
        <a href="#">📊 Results</a>
        <a href="#">⚙️ Settings</a>
    </div>

    <!-- Main Content -->
    <div class="main">

        <div class="topbar">
            <div>
                <h1>Student Management</h1>
                <p>Manage and monitor all registered students.</p>
            </div>

            <div class="admin">
                👤 Administrator
            </div>
        </div>

        <!-- Students Card -->
        <div class="card">

            <div class="card-header">
                <div>
                    <h2>Students List</h2>
                    <p style="color:#64748b; font-size:13px; margin-top:6px;">
                        View all registered students
                    </p>
                </div>

                <div class="actions">
                    <input type="text"
                           class="search"
                           placeholder="Search students...">

                    <a href="#" class="add-btn">
                        + Add Student
                    </a>
                </div>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Email Address</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td>{{ $student->id }}</td>
                                <td class="student-name">
                                    {{ $student->name }}
                                </td>
                                <td>{{ $student->email }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">
                                    <div class="empty-state">
                                        <div class="empty-icon">👨‍🎓</div>
                                        <h3>No Students Found</h3>
                                        <p>
                                            There are currently no registered
                                            students in the system.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        <div class="footer">
            © {{ date('Y') }} Admin Panel. All rights reserved.
        </div>

    </div>

</body>
</html>
