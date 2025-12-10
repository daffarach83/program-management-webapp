<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }}</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background: #f5f6fa;
            margin: 0;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            height: 100vh;
            background: #12131a;
            color: white;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
        }

        .sidebar h5 {
            color: white;
        }

        .sidebar .menu a {
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            text-decoration: none;
            border-radius: 5px;
        }

        .sidebar .menu a.active,
        .sidebar .menu a:hover {
            background: #1f1f2e;
        }

        /* Topbar */
        .topbar {
            height: 60px;
            background: #ffffff;
            border-bottom: 1px solid #ddd;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            left: 240px;
            right: 0;
            top: 0;
            z-index: 1000;
        }

        .topbar input {
            max-width: 300px;
        }

        /* Main content */
        .content {
            margin-left: 240px;
            margin-top: 60px;
            padding: 20px;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h5 class="mb-4">PMTool</h5>

        <span class="text-muted small">Project</span>
        <div class="fw-bold mb-4">My Project BAX</div>

        <div class="menu">
            <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <a href="/program" class="{{ request()->is('program*') ? 'active' : '' }}">
                <i class="bi bi-journal-code"></i> Program
            </a>

            <a href="/category" class="{{ request()->is('category*') ? 'active' : '' }}">
                <i class="bi bi-folder2-open"></i> Category
            </a>

            <a href="/settings">
                <i class="bi bi-gear"></i> Settings
            </a>
        </div>
    </div>

    <!-- Topbar -->
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-list fs-4"></i>
            <input type="text" placeholder="Search..." class="form-control">
        </div>

        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-bell fs-4"></i>
            <img src="https://i.pravatar.cc/40" class="rounded-circle">
            <span class="fw-semibold">{{ Auth::user()->name ?? 'User' }}</span>
        </div>
    </div>

    <!-- Main content -->
    <div class="content">
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
