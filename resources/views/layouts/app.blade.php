<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BFC Academy')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/bfc-logo.jpg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 240px;
            --navy: #1a2332;
            --navy-light: #243044;
            --accent: #2c5282;
            --bg: #f5f6fa;
            --shadow: 0 1px 3px rgba(0,0,0,0.08);
        }
        * { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; }
        body { margin: 0; background: var(--bg); color: #212529; }

        /* Sidebar */
        .sidebar {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: var(--sidebar-width);
            background: var(--navy);
            display: flex; flex-direction: column;
            z-index: 1000;
        }
        .sidebar-brand {
            padding: 18px 20px;
            color: #fff;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-brand img {
            border: 1px solid rgba(255,255,255,0.25);
            box-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        .sidebar-nav { flex: 1; padding: 12px 0; }
        .sidebar-nav .nav-item { margin: 2px 0; }
        .sidebar-nav .nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 20px;
            color: rgba(255,255,255,0.65);
            font-size: .875rem;
            text-decoration: none;
            border-left: 3px solid transparent;
            transition: background .15s, color .15s;
        }
        .sidebar-nav .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.04);
        }
        .sidebar-nav .nav-link.active {
            color: #fff;
            background: var(--navy-light);
            border-left-color: var(--accent);
        }
        .sidebar-nav .nav-link i { font-size: 1.1rem; width: 20px; text-align: center; }
        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-footer .btn-logout {
            display: flex; align-items: center; gap: 8px;
            width: 100%; padding: 8px 12px;
            background: none; border: 1px solid rgba(255,255,255,0.15);
            color: rgba(255,255,255,0.6); border-radius: 4px;
            font-size: .8rem; cursor: pointer;
            transition: background .15s, color .15s;
        }
        .sidebar-footer .btn-logout:hover { background: rgba(255,255,255,0.08); color: #fff; }

        /* Main */
        .main-wrapper { margin-left: var(--sidebar-width); min-height: 100vh; }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e5ea;
            padding: 16px 28px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .topbar h1 { margin: 0; font-size: 1.15rem; font-weight: 600; color: #212529; }
        .topbar .user-name { font-size: .85rem; color: #6c757d; }
        .topbar .user-name i { margin-right: 4px; }
        .content-area { padding: 24px 28px; }

        /* Cards */
        .card { border: 1px solid #e2e5ea; border-radius: 6px; box-shadow: var(--shadow); }
        .card-header { background: #fff; border-bottom: 1px solid #e2e5ea; font-weight: 600; }

        /* Tables */
        .table th { font-weight: 600; font-size: .8rem; text-transform: uppercase; letter-spacing: .3px; color: #6c757d; background: #f8f9fb; }
        .table td { vertical-align: middle; font-size: .875rem; }
        .table-striped > tbody > tr:nth-of-type(odd) > * { background-color: #fafbfc; }

        /* Buttons */
        .btn-accent { background: var(--accent); border-color: var(--accent); color: #fff; }
        .btn-accent:hover { background: #234a73; border-color: #234a73; color: #fff; }

        /* Badges */
        .badge-aktif { background: #d4edda; color: #155724; font-weight: 500; }
        .badge-nonaktif { background: #e9ecef; color: #6c757d; font-weight: 500; }
        .badge-lunas { background: #d4edda; color: #155724; font-weight: 500; }
        .badge-belum { background: #fff3cd; color: #856404; font-weight: 500; }

        /* Stat cards */
        .stat-card {
            display: flex; align-items: center; gap: 16px;
            background: #fff; border: 1px solid #e2e5ea; border-radius: 6px;
            padding: 20px; box-shadow: var(--shadow);
        }
        .stat-card .stat-icon {
            width: 48px; height: 48px; border-radius: 6px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
        }
        .stat-card .stat-value { font-size: 1.5rem; font-weight: 700; color: #212529; line-height: 1.2; }
        .stat-card .stat-label { font-size: .8rem; color: #6c757d; }

        /* Pagination */
        .pagination { margin: 0; }
        .page-link { font-size: .85rem; color: var(--accent); }
        .page-item.active .page-link { background: var(--accent); border-color: var(--accent); }

        /* SweetAlert2 Theme Customization */
        .swal2-popup.swal2-toast {
            box-shadow: 0 4px 14px rgba(0,0,0,0.12) !important;
            border: 1px solid #e2e5ea !important;
            font-size: 0.9rem !important;
        }
        .swal2-popup.swal2-modal {
            border-radius: 8px !important;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Sidebar --}}
    <aside class="sidebar">
        <div class="sidebar-brand d-flex align-items-center gap-3">
            <img src="{{ asset('images/bfc-logo.jpg') }}" alt="BFC Academy" style="width:38px;height:38px;border-radius:6px;object-fit:cover;">
            <div class="d-flex flex-column">
                <span style="font-weight:700;font-size:1.05rem;letter-spacing:0.5px;color:#fff;line-height:1.2;">BFC ACADEMY</span>
                <span style="font-size:0.68rem;color:rgba(255,255,255,0.5);letter-spacing:0.5px;">EST. 2010 • FUTSAL</span>
            </div>
        </div>
        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-grid"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('players.*') ? 'active' : '' }}" href="{{ route('players.index') }}">
                        <i class="bi bi-people"></i> Pemain
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('coaches.*') ? 'active' : '' }}" href="{{ route('coaches.index') }}">
                        <i class="bi bi-person-badge"></i> Pelatih
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('programs.*') ? 'active' : '' }}" href="{{ route('programs.index') }}">
                        <i class="bi bi-journal-text"></i> Program
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}" href="{{ route('payments.index') }}">
                        <i class="bi bi-cash-stack"></i> Pembayaran
                    </a>
                </li>
            </ul>
        </nav>
        <div class="sidebar-footer">
            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="button" class="btn-logout" onclick="confirmLogout()">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="main-wrapper">
        <header class="topbar">
            <h1>@yield('page-title', 'Dashboard')</h1>
            <span class="user-name"><i class="bi bi-person-circle"></i> {{ Auth::user()->name ?? 'Admin' }}</span>
        </header>

        <div class="content-area">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // SweetAlert2 Toast Global Configuration
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        // Flash Session Notifications
        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: @json(session('success'))
            });
        @endif

        @if(session('error'))
            Toast.fire({
                icon: 'error',
                title: @json(session('error'))
            });
        @endif

        @if(session('warning'))
            Toast.fire({
                icon: 'warning',
                title: @json(session('warning'))
            });
        @endif

        @if(session('info'))
            Toast.fire({
                icon: 'info',
                title: @json(session('info'))
            });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan Data',
                html: '<ul class="text-start ps-3 mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
                confirmButtonColor: '#2c5282',
                confirmButtonText: 'Tutup'
            });
        @endif

        // Global Delete Confirmation Dialog
        document.addEventListener('submit', function (e) {
            const form = e.target;
            const methodInput = form.querySelector('input[name="_method"][value="DELETE"]');

            if (methodInput && !form.dataset.confirmed) {
                e.preventDefault();

                Swal.fire({
                    title: 'Konfirmasi Hapus Data',
                    text: 'Apakah Anda yakin ingin menghapus data ini? Data yang terhapus tidak dapat dikembalikan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    focusCancel: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.dataset.confirmed = "true";
                        form.submit();
                    }
                });
            }
        });

        // Logout Confirmation Dialog
        function confirmLogout() {
            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: 'Apakah Anda yakin ingin keluar dari sistem BFC Academy?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2c5282',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="bi bi-box-arrow-left me-1"></i> Ya, Logout',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
