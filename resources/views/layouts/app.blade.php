<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Presensi Pencak Organisasi')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #493a09c2;
            --primary-light: #423704;
            --secondary-color: #3b2f06;
            --accent-color: #3c350a;
            --accent-dark: #e6a200;
            --light-color: #faf5e4;
            --dark-color: #333333;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
            color: var(--dark-color);
        }
        
        .sidebar {
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            min-height: 100vh;
            position: fixed;
            width: 280px;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            transition: all 0.3s;
        }
        
        .sidebar:hover {
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.2);
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 5px;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.15);
            transform: translateX(5px);
        }
        
        .sidebar .nav-link i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }
        
        .main-content {
            margin-left: 280px;
            padding: 25px;
            transition: all 0.3s;
        }
        
        .header {
            background: white;
            padding: 18px 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 5px solid var(--primary-color);
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            background: linear-gradient(90deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: white;
            border-radius: 12px 12px 0 0 !important;
            padding: 15px 25px;
            font-weight: 600;
            border-bottom: none;
        }
        
        .badge-presensi {
            font-weight: 500;
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 0.8rem;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            background-color: var(--light-color);
            padding: 14px 20px;
            font-weight: 600;
            color: var(--secondary-color);
            border-top: none;
        }
        
        .table td {
            padding: 14px 20px;
            vertical-align: middle;
            border-top: 1px solid #f0f0f0;
        }
        
        .table tr:hover td {
            background-color: rgba(44, 120, 108, 0.05);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 500;
            padding: 8px 18px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(44, 120, 108, 0.3);
        }
        
        .stats-icon {
            font-size: 1.8rem;
            padding: 18px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.15);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
        }
        
        .user-profile img {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border: 3px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }
        
        .user-profile img:hover {
            transform: scale(1.1);
        }
        
        .sidebar-brand {
            padding: 25px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            margin-bottom: 10px;
        }
        
        .sidebar-brand h4 {
            margin-bottom: 5px;
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: 1px;
        }
        
        .sidebar-brand h5 {
            font-size: 0.9rem;
            opacity: 0.9;
            font-weight: 400;
        }
        
        .stat-card {
            border-left: 4px solid;
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card.total-siswa {
            border-left-color: var(--primary-color);
        }
        
        .stat-card.hadir {
            border-left-color: #28a745;
        }
        
        .stat-card.izin {
            border-left-color: #ffc107;
        }
        
        .stat-card.alpa {
            border-left-color: #dc3545;
        }
        
        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-title {
            font-size: 0.9rem;
            color: #6c757d;
            font-weight: 500;
        }
        
        .btn-action {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: all 0.2s;
        }
        
        .btn-action:hover {
            transform: scale(1.1);
        }
        
        .date-badge {
            background-color: var(--light-color);
            color: var(--secondary-color);
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
        }
        
        .date-badge i {
            margin-right: 5px;
        }
        
        .search-box {
            position: relative;
            max-width: 250px;
        }
        
        .search-box input {
            padding-left: 40px;
            border-radius: 20px;
            border: 1px solid #e0e0e0;
        }
        
        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
        
        .progress-thin {
            height: 6px;
            border-radius: 3px;
        }
        
        .attendance-progress {
            width: 80px;
            display: inline-block;
        }
        
        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
                overflow: hidden;
            }
            
            .sidebar .nav-link span {
                display: none;
            }
            
            .sidebar .nav-link i {
                margin-right: 0;
                font-size: 1.3rem;
            }
            
            .sidebar-brand h4, .sidebar-brand h5 {
                display: none;
            }
            
            .main-content {
                margin-left: 80px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <h4>Presensi</h4>
            <h5>Pencak Organisasi </h5>
        </div>
        <ul class="nav flex-column px-3 pt-3">
            <li class="nav-item">
                <a class="nav-link active" href="{{route('dashboard')}}">
                    <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
                </a>
            </li>
            {{-- <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-people-fill"></i> <span>Siswa</span>
                </a>
            </li> --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('students.index') }}">
                    <i class="bi bi-clipboard-check"></i> <span>Data Siswa</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{route('presences.index')}}">
                    <i class="bi bi-person-badge-fill"></i> <span>Presensi</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{route('pembina.index')}}">
                    <i class="bi bi-person-badge-fill"></i> <span>Pembina</span>
                </a>
            </li>
            {{-- <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-calendar-event"></i> <span>Kegiatan</span>
                </a>
            </li> --}}
            <li class="nav-item">
                <a class="nav-link" href="{{route('reports.index')}}">
                    <i class="bi bi-journal-text"></i> <span>Laporan</span>
                </a>
            </li>
            </li><li class="nav-item">
                <a class="nav-link" href="{{route('scores.index')}}">
                    <i class="bi bi-journal-text"></i> <span>Nilai</span>
                </a>
            </li>
            <li class="nav-item mt-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link bg-transparent border-0 w-100 text-start">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <div class="d-flex align-items-center">
                <h3 class="mb-0"><i class="bi bi-speedometer2 me-2 text-primary"></i> @yield('name', 'Dashboard Presensi')</h3>
                {{-- <span class="date-badge ms-3"><i class="bi bi-calendar3"></i> 07 Mei 2025</span> --}}
            </div>
            <div class="d-flex align-items-center">
                <div class="search-box me-3">
                    {{-- <i class="bi bi-search"></i> --}}
                    {{-- <input type="text" class="form-control form-control-sm" placeholder="Cari..."> --}}
                </div>
                <div class="user-profile d-flex align-items-center">
                    <div class="me-3 text-end">
                        <div class="fw-medium">Admin</div>
                        <small class="text-muted">Pencak Organisasi</small>
                    </div>
                    <img src="https://ui-avatars.com/api/?name=Admin+Masjid&background=2c786c&color=fff" class="rounded-circle" alt="Profile">
                </div>
            </div>
        </div>

        <!-- Content -->
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @yield('scripts')
</body>
</html>