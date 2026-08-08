<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Monitoring Klaim Prolanis</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        body{
            background:#edf2f7;
            font-family:'Segoe UI',sans-serif;
        }

        .sidebar{
            width:270px;
            min-height:100vh;
            background:linear-gradient(180deg,#0d6efd,#084298);
            position:fixed;
            top:0;
            left:0;
            overflow-y:auto;
            color:#fff;
            box-shadow:0 0 20px rgba(0,0,0,.15);
        }

        .logo{
            text-align:center;
            font-size:30px;
            font-weight:bold;
            padding:30px 0;
        }

        .sidebar a{
            display:flex;
            align-items:center;
            gap:12px;
            text-decoration:none;
            color:#fff;
            padding:15px 20px;
            margin:8px 15px;
            border-radius:12px;
            transition:.25s;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,.15);
            transform:translateX(5px);
        }

        .sidebar a.active{
            background:#fff;
            color:#0d6efd;
            font-weight:bold;
        }

        .content{
            margin-left:270px;
            padding:30px;
        }

        .navbar-custom{
            background:#fff;
            border-radius:18px;
            box-shadow:0 5px 20px rgba(0,0,0,.08);
            padding:20px 30px;
            margin-bottom:30px;
        }

        .card{
            border:none;
            border-radius:18px;
            box-shadow:0 5px 20px rgba(0,0,0,.08);
            transition:.3s;
        }

        .card:hover{
            transform:translateY(-3px);
        }

        .table{
            border-radius:15px;
            overflow:hidden;
        }

        .table thead{
            background:#0d6efd;
            color:#fff;
        }

        .form-control,
        .form-select{
            border-radius:10px;
        }

        .btn{
            border-radius:10px;
        }

        .badge{
            border-radius:25px;
            padding:8px 12px;
        }

        .footer{
            margin-top:40px;
            text-align:center;
            color:#6c757d;
            font-size:14px;
        }

    </style>

</head>

<body>

<div class="sidebar">

    <div class="logo">

        <i class="bi bi-heart-pulse-fill"></i>

        Prolanis

    </div>

    <div class="px-2">

        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        <a href="{{ route('import.index') }}"
           class="{{ request()->routeIs('import.*') ? 'active' : '' }}">
            <i class="bi bi-upload"></i>
            Import Excel
        </a>

        <a href="{{ route('claims.index') }}"
           class="{{ request()->routeIs('claims.*') ? 'active' : '' }}">
            <i class="bi bi-table"></i>
            Data Klaim
        </a>

        <a href="{{ route('fktps.index') }}"
           class="{{ request()->routeIs('fktps.*') ? 'active' : '' }}">
            <i class="bi bi-hospital"></i>
            Data FKTP
        </a>

        <a href="{{ route('grafik.index') }}"
           class="{{ request()->routeIs('grafik.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i>
            Grafik
        </a>

        <a href="{{ route('riwayat.index') }}"
           class="{{ request()->routeIs('riwayat.*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i>
            Riwayat Import
        </a>

    </div>

</div>

<div class="content">

    <div class="navbar-custom d-flex justify-content-between align-items-center">

        <div>

            <h2 class="fw-bold mb-0">
                Dashboard Monitoring Klaim Prolanis
            </h2>

            <small class="text-muted">
                Monitoring Data Klaim BPJS Kesehatan
            </small>

        </div>

        <div class="text-end">

            <i class="bi bi-person-circle fs-1 text-primary"></i>

            <div class="small text-muted">
                Administrator
            </div>

        </div>

    </div>

    @yield('content')

    <div class="footer">

        © {{ date('Y') }} Dashboard Monitoring Klaim Prolanis

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>