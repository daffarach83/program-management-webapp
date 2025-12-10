<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            background: #f5f6fa;
            font-family: 'Inter', sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            height: 100vh;
            background: #151c2c;
            color: #fff;
            position: fixed;
            padding: 20px;
        }
        .sidebar .menu a {
            display: block;
            padding: 10px 15px;
            margin-bottom: 6px;
            border-radius: 8px;
            color: #cbd3e1;
            text-decoration: none;
        }
        .sidebar .menu a.active, 
        .sidebar .menu a:hover {
            background: #1e2a3b;
            color: white;
        }

        /* NAVBAR */
        .topbar {
            margin-left: 240px;
            height: 60px;
            background: white;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            padding: 0 20px;
            justify-content: space-between;
        }

        /* MAIN CONTENT */
        .content {
            margin-left: 260px;
            padding: 30px;
        }

        /* STAT CARDS */
        .stats-box {
            padding: 25px;
            border-radius: 15px;
            color: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            background-size: cover;
            background-position: center;
        }

        .bg-blue { background: linear-gradient(135deg, #4160ff, #3551e0); }
        .bg-red { background: linear-gradient(135deg, #ff5670, #dd3b54); }
        .bg-purple { background: linear-gradient(135deg, #b166ff, #9145e6); }

        /* RIGHT SIDEBAR */
        .right-panel {
            width: 330px;
            position: fixed;
            right: 0;
            top: 60px;
            bottom: 0;
            background: white;
            padding: 20px;
            border-left: 1px solid #eee;
            overflow-y: auto;
        }

        .activity-item {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .activity-item img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h5 class="text-white mb-4">Program Managment APp</h5>

        <span class="text-muted small">Project</span>
        <div class="fw-bold mb-4">My Project</div>

        <div class="menu">
            <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>

            <a href="/program" class="{{ request()->is('program*') ? 'active' : '' }}">
                <i class="bi bi-journal-code me-2"></i> Program
            </a>

            <a href="/category" class="{{ request()->is('category*') ? 'active' : '' }}">
                <i class="bi bi-folder2-open me-2"></i> Category
            </a>

            <a href="/settings">
                <i class="bi bi-gear me-2"></i> Settings
            </a>
        </div>
    </div>

    <!-- NAVBAR -->
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-list fs-4"></i>
            <input type="text" placeholder="Search..." class="form-control" style="width:300px;">
        </div>

        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-bell fs-4"></i>
            <img src="https://i.pravatar.cc/40" class="rounded-circle">
            <span class="fw-semibold">{{ Auth::user()->name }}</span>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="content">

        <h3 class="fw-bold">Hello, {{ Auth::user()->name }}!</h3>
        <p class="text-muted mb-4">Welcome & let's find some bugs today.</p>

        <!-- STAT CARDS -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stats-box bg-blue">
                    <h5>Upcoming Project</h5>
                    <h2 class="fw-bold">{{ $pendingCount }}</h2>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stats-box bg-red">
                    <h5>On Progress</h5>
                    <h2 class="fw-bold">{{ $processCount }}</h2>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stats-box bg-purple">
                    <h5>Finished</h5>
                    <h2 class="fw-bold">{{ $finishedCount }}</h2>
                </div>
            </div>
        </div>


        <!-- ISSUES TABLE -->
        <div class="card mb-4">
            <div class="card-header fw-bold">Programs</div>

            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th> <!-- Tambahan kolom Category -->
                        <th>Due Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($programs as $program)
                        <tr>
                            <td>{{ $program->title }}</td>
                            <td>{{ $program->category->name ?? '-' }}</td> <!-- Tampilkan Category -->
                            <td>{{ $program->due_date ? $program->due_date->format('d M, Y') : '-' }}</td>
                            <td>
                                <span class="badge 
                                    {{ $program->status === 'pending' ? 'bg-warning' : 
                                    ($program->status === 'process' ? 'bg-primary' : 
                                    ($program->status === 'finished' ? 'bg-success' : 'bg-secondary')) }}">
                                    {{ strtoupper($program->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No programs found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>



        <!-- ON GOING -->
<div class="card mb-5">
    <div class="card-header fw-bold">HIGH PRIORITY</div>

    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Progress</th>
            </tr>
        </thead>
        <tbody>
            @forelse($upcomingPrograms as $program)
                <tr>
                    <td>{{ $program->title }}</td>
                    <td>{{ $program->category?->name ?? '-' }}</td>
                    <td style="color: #FE9900; font-weight: bold;">{{ $program->due_date?->format('d M Y') ?? '-' }}</td>
                    <td>
                        <span class="badge 
                            @if($program->status == 'pending') bg-secondary
                            @elseif($program->status == 'process') bg-warning text-dark
                            @elseif($program->status == 'finished') bg-success
                            @endif">
                            {{ strtoupper($program->status) }}
                        </span>
                    </td>
                    <td>
                        <!-- Dummy progress bar -->
                        <progress value="{{ rand(10, 90) }}" max="100"></progress>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">No programs in next 7 days.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>


</body>
</html>
