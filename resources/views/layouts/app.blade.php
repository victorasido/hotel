<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel PMS | @yield('title')</title>
    
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            /* SaaS Dark Theme Palette */
            --bg-base: #0f172a;        /* Slate 900 */
            --bg-surface: #1e293b;     /* Slate 800 */
            --bg-hover: #334155;       /* Slate 700 */
            --border-color: #334155;   /* Slate 700 */
            
            --text-main: #f8fafc;      /* Slate 50 */
            --text-muted: #94a3b8;     /* Slate 400 */
            
            --primary: #6366f1;        /* Indigo 500 */
            --primary-hover: #4f46e5;  /* Indigo 600 */
            
            --success: #10b981;        /* Emerald 500 */
            --success-bg: rgba(16, 185, 129, 0.1);
            
            --warning: #f59e0b;        /* Amber 500 */
            --warning-bg: rgba(245, 158, 11, 0.1);
            
            --danger: #ef4444;         /* Red 500 */
            --danger-bg: rgba(239, 68, 68, 0.1);
            
            --info: #3b82f6;           /* Blue 500 */
            --info-bg: rgba(59, 130, 246, 0.1);
            
            --sidebar-width: 260px;
            --header-height: 70px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        
        body {
            background-color: var(--bg-base);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            overflow: hidden; /* Prevent full body scroll, handle in main-content */
        }

        /* -----------------------
           Sidebar
        ------------------------ */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--bg-surface);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            z-index: 10;
        }

        .sidebar-brand {
            height: var(--header-height);
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            border-bottom: 1px solid var(--border-color);
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-main);
            text-decoration: none;
            letter-spacing: 0.5px;
        }
        
        .sidebar-brand i { color: var(--primary); margin-right: 10px; }

        .nav-menu {
            padding: 1.5rem 0;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .nav-item {
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }

        .nav-item i { width: 24px; text-align: center; margin-right: 12px; font-size: 1.1rem; }
        
        .nav-item:hover {
            background-color: var(--bg-hover);
            color: var(--text-main);
        }

        .nav-item.active {
            background-color: rgba(99, 102, 241, 0.1);
            color: var(--primary);
            border-left-color: var(--primary);
        }

        /* -----------------------
           Main Layout
        ------------------------ */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0; /* Important for flex-child text truncation */
        }

        /* Header */
        .top-header {
            height: var(--header-height);
            background-color: var(--bg-surface);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            z-index: 5;
        }

        .header-search {
            position: relative;
            width: 300px;
        }
        
        .header-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .header-search input {
            width: 100%;
            background-color: var(--bg-base);
            border: 1px solid var(--border-color);
            border-radius: 9999px;
            padding: 0.5rem 1rem 0.5rem 2.5rem;
            color: var(--text-main);
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        
        .header-search input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .avatar {
            width: 36px;
            height: 36px;
            background-color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* Content Area */
        .main-content {
            flex: 1;
            padding: 2rem;
            overflow-y: auto;
            background-color: var(--bg-base);
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 0.25rem;
        }

        .page-subtitle {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        /* -----------------------
           Components
        ------------------------ */
        .card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.6rem 1.25rem;
            border-radius: 0.5rem;
            border: 1px solid transparent;
            font-weight: 500;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            gap: 0.5rem;
        }
        
        .btn-primary { background-color: var(--primary); color: white; }
        .btn-primary:hover { background-color: var(--primary-hover); }
        
        .btn-outline { background-color: transparent; border-color: var(--border-color); color: var(--text-main); }
        .btn-outline:hover { background-color: var(--bg-hover); }

        .btn-icon { padding: 0.5rem; border-radius: 0.375rem; background: transparent; border: 1px solid transparent; color: var(--text-muted); cursor: pointer; transition: all 0.2s; }
        .btn-icon:hover { background: var(--bg-hover); color: var(--text-main); }
        .btn-icon.success:hover { color: var(--success); background: var(--success-bg); }
        .btn-icon.danger:hover { color: var(--danger); background: var(--danger-bg); }

        /* Tables */
        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 1rem 1.5rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            font-weight: 600;
            border-bottom: 1px solid var(--border-color);
        }

        td {
            padding: 1rem 1.5rem;
            font-size: 0.95rem;
            color: var(--text-main);
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
        }

        tbody tr:hover { background-color: rgba(255, 255, 255, 0.02); }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }
        .badge-pending { background-color: var(--warning-bg); color: var(--warning); }
        .badge-confirmed { background-color: var(--info-bg); color: var(--info); }
        .badge-checked_in { background-color: var(--success-bg); color: var(--success); }
        .badge-checked_out { background-color: var(--border-color); color: var(--text-muted); }

        /* Alerts */
        .alert { padding: 1rem 1.5rem; border-radius: 0.5rem; margin-bottom: 1.5rem; font-size: 0.95rem; display: flex; align-items: center; gap: 0.75rem; }
        .alert-success { background-color: var(--success-bg); border: 1px solid rgba(16,185,129,0.2); color: var(--success); }
        .alert-error { background-color: var(--danger-bg); border: 1px solid rgba(239,68,68,0.2); color: var(--danger); }

        /* Forms */
        .form-group { margin-bottom: 1.25rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-size: 0.875rem; font-weight: 500; color: var(--text-muted); }
        .form-control {
            width: 100%;
            padding: 0.6rem 1rem;
            background-color: var(--bg-base);
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            color: var(--text-main);
            font-size: 0.95rem;
            transition: all 0.2s;
        }
        .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2); }

        /* Helpers */
        .flex { display: flex; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-2 { gap: 0.5rem; }
        .gap-4 { gap: 1rem; }
        .text-muted { color: var(--text-muted); }
        .text-sm { font-size: 0.875rem; }
        .mt-4 { margin-top: 1rem; }
        .mb-4 { margin-bottom: 1rem; }
        
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <a href="{{ route('reservations.index') }}" class="sidebar-brand">
            <i class="fa-solid fa-hotel"></i> Hotel PMS
        </a>
        
        <div class="nav-menu">
            <a href="{{ route('reservations.index') }}" class="nav-item {{ request()->routeIs('reservations.index') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i> Dashboard
            </a>
            <a href="{{ route('reservations.create') }}" class="nav-item {{ request()->routeIs('reservations.create') ? 'active' : '' }}">
                <i class="fa-solid fa-calendar-plus"></i> New Booking
            </a>
            <a href="{{ route('rooms.index') }}" class="nav-item {{ request()->routeIs('rooms.*') ? 'active' : '' }}">
                <i class="fa-solid fa-bed"></i> Room Inventory
            </a>
            <a href="{{ route('guests.index') }}" class="nav-item {{ request()->routeIs('guests.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i> Guests
            </a>
            <a href="{{ route('invoices.index') }}" class="nav-item {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-invoice-dollar"></i> Invoices
            </a>
            <a href="{{ route('settings.index') }}" class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <i class="fa-solid fa-gear"></i> Settings
            </a>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        
        <!-- Top Header -->
        <header class="top-header">
            <div class="header-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Search guests, rooms, reservations...">
            </div>
            
            <div class="user-profile">
                <span class="text-muted text-sm"><i class="fa-regular fa-clock"></i> {{ now()->format('D, M j - g:i A') }}</span>
                <div style="width: 1px; height: 24px; background: var(--border-color); margin: 0 0.5rem;"></div>
                <div class="avatar">
                    <i class="fa-solid fa-user"></i>
                </div>
                <div>
                    <div style="font-weight: 500; font-size: 0.9rem;">Front Desk</div>
                    <div class="text-muted text-sm">Manager</div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <ul style="margin-left: 1.5rem;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
            
        </main>
    </div>

</body>
</html>
