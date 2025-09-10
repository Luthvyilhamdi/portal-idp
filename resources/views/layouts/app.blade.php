<!DOCTYPE html>
<html lang="{{ session('bahasa', 'id') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal IDP Karyawan - PT PIM</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo2.png') }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background 0.3s, color 0.3s;
        }
        .wrapper {
            display: flex;
            flex: 1;
            margin-top: 56px;
        }
        .sidebar {
            width: 250px;
            background: #343a40;
            color: white;
            min-height: calc(100vh - 56px);
            transition: width 0.3s ease;
            overflow-x: hidden;
            position: fixed;
            top: 56px;
            left: 0;
        }
        .sidebar.collapsed {
            width: 70px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 20px;
            white-space: nowrap;
            transition: background 0.2s, font-weight 0.2s;
        }
        .sidebar a:hover {
            background: #495057;
        }
        .sidebar a.active {
            background: #124289ff; /* biru Bootstrap */
            font-weight: bold;
        }
        .sidebar a i {
            min-width: 25px;
            text-align: center;
        }
        .sidebar a span {
            margin-left: 10px;
        }
        .sidebar.collapsed a span,
        .sidebar.collapsed h4 span {
            display: none;
        }
        .content {
            flex: 1;
            padding: 20px;
            margin-left: 250px;
            transition: margin-left 0.3s ease;
        }
        .sidebar.collapsed ~ .content {
            margin-left: 70px;
        }
        footer {
            text-align: center;
            padding: 12px;
            margin-top: auto;
            transition: background 0.3s, color 0.3s;
        }
        #toggleSidebar {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Submenu */
        .sidebar .submenu {
            background: #2d3238;
        }
        .sidebar .submenu a {
            font-size: 0.9rem;
            padding: 8px 20px;
            color: #bbb;
        }
        .sidebar .submenu a:hover,
        .sidebar .submenu a.active {
            background: #0d6efd;
            color: #fff;
            font-weight: bold;
        }

        /* Tema Dark */
        body.dark {
            background: #1e1e1e;
            color: #ddd;
        }
        body.dark .content {
            background: #2c2c2c;
        }
        body.dark .sidebar {
            background: #111;
        }
        body.dark footer {
            background: #111;
            color: #aaa;
        }
        /* Tema Light */
        body.light {
            background: #f8f9fa;
            color: #212529;
        }
        body.light .content {
            background: #f8f9fa;
        }
        body.light .sidebar {
            background: #343a40;
        }
        body.light footer {
            background: #343a40;
            color: #ddd;
        }

        /* Icon rotate */
        .sidebar a .toggle-icon {
            transition: transform 0.3s;
        }
        .sidebar a[aria-expanded="true"] .toggle-icon {
            transform: rotate(180deg);
        }
    </style>
</head>
<body class="{{ session('tema', 'light') }}">

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark fixed-top">
        <div class="container-fluid d-flex justify-content-between">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/dashboard') }}">
                <img src="{{ asset('images/logo2.png') }}" 
                    alt="Logo" 
                    class="me-2" 
                    style="height: 42px; width: auto;">
                <span>Portal IDP PT PIM</span>
            </a>
            <form action="{{ route('logout') }}" method="POST" class="d-flex">
                @csrf
                <button class="btn btn-danger">
                    <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="d-flex justify-content-between align-items-center px-3 py-3">
                <h4 class="m-0"><span>Menu</span></h4>
                <button class="btn btn-sm btn-outline-light" id="toggleSidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>

            <a href="{{ url('/dashboard') }}" class="{{ Request::is('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i> <span>Dashboard</span>
            </a>

            @if(Auth::user()->role === 'admin')
                <a href="{{ route('karyawans.index') }}" class="{{ Request::is('karyawans*') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-tie"></i> <span>Data Karyawan IDP</span>
                </a>
                <a href="{{ route('master-kompetensi.index') }}" class="{{ Request::is('master-kompetensi*') ? 'active' : '' }}">
                    <i class="fa-solid fa-book-open"></i> <span>Kamus Kompetensi</span>
                </a>
                <a href="{{ route('program-pengembangan.index') }}" class="{{ Request::is('program-pengembangan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-alt"></i> <span>Hasil Assessment</span>
                </a>
                <a href="{{ route('laporan.index') }}" class="{{ Request::is('laporan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-column"></i> <span>Laporan</span>
                </a>

                <!-- Collapsible Pengaturan -->
                <a data-bs-toggle="collapse" href="#submenuPengaturan" role="button"
                   aria-expanded="{{ Request::is('pengaturan*') ? 'true' : 'false' }}"
                   class="{{ Request::is('pengaturan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-gear"></i> <span>Pengaturan</span>
                    <i class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
                </a>
                <div class="collapse submenu {{ Request::is('pengaturan*') ? 'show' : '' }}" id="submenuPengaturan">
                    <a href="{{ route('pengaturan.profil') }}" class="{{ Request::is('pengaturan/profil') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-gear"></i> <span>Profil Akun</span>
                    </a>
                    <a href="{{ route('pengaturan.preferensi') }}" class="{{ Request::is('pengaturan/preferensi') ? 'active' : '' }}">
                        <i class="fa-solid fa-sliders"></i> <span>Preferensi Aplikasi</span>
                    </a>
                    <a href="{{ route('pengaturan.users') }}" class="{{ Request::is('pengaturan/users') ? 'active' : '' }}">
                        <i class="fa-solid fa-users-gear"></i> <span>Manajemen User</span>
                    </a>
                </div>

            @elseif(Auth::user()->role === 'user')
                <a href="{{ route('program-pengembangan.index') }}" class="{{ Request::is('program-pengembangan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-alt"></i> <span>Hasil Assessment</span>
                </a>
                <a href="{{ route('laporan.index') }}" class="{{ Request::is('laporan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-upload"></i> <span>Upload Evidence</span>
                </a>

                <!-- Collapsible Pengaturan -->
                <a data-bs-toggle="collapse" href="#submenuPengaturan" role="button"
                   aria-expanded="{{ Request::is('pengaturan*') ? 'true' : 'false' }}"
                   class="{{ Request::is('pengaturan*') ? 'active' : '' }}">
                    <i class="fa-solid fa-gear"></i> <span>Pengaturan</span>
                    <i class="fa-solid fa-chevron-down ms-auto toggle-icon"></i>
                </a>
                <div class="collapse submenu {{ Request::is('pengaturan*') ? 'show' : '' }}" id="submenuPengaturan">
                    <a href="{{ route('pengaturan.profil') }}" class="{{ Request::is('pengaturan/profil') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-gear"></i> <span>Profil Akun</span>
                    </a>
                    <a href="{{ route('pengaturan.preferensi') }}" class="{{ Request::is('pengaturan/preferensi') ? 'active' : '' }}">
                        <i class="fa-solid fa-sliders"></i> <span>Preferensi Aplikasi</span>
                    </a>
                </div>
            @endif
        </div>

        <!-- Content -->
        <div class="content">
            @yield('content')
        </div>
    </div>

    <!-- Footer -->
    <footer>
        © {{ date('Y') }} MPSDM - All Rights Reserved
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Toggle Sidebar
        document.getElementById("toggleSidebar").addEventListener("click", function () {
            document.getElementById("sidebar").classList.toggle("collapsed");
        });

        // SweetAlert Notifikasi
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session("success") }}',
                timer: 2500,
                showConfirmButton: false
            });
        @endif

        @if(session('password_success'))
            Swal.fire({
                icon: 'success',
                title: 'Password Diganti',
                text: '{{ session("password_success") }}',
                timer: 2500,
                showConfirmButton: false
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session("error") }}'
            });
        @endif
    </script>
</body>
</html>
