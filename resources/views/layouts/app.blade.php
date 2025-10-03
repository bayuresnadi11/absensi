<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --sidebar-width: 260px;
            --accent: #0d6efd;
            --muted: #6c757d;
            --card-bg: #ffffff;
            --soft: #f8fafc;
        }

        /* Layout */
        body {
            background: linear-gradient(180deg, #f4f7fb 0%, #ffffff 100%);
            min-height: 100vh;
            font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            color: #1f2937;
            margin: 0;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #0b2340 0%, #13293b 100%);
            color: #eff6ff;
            padding: 22px;
            box-shadow: 4px 0 18px rgba(11, 35, 64, 0.12);
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            overflow-y: auto;
        }

        .sidebar h4 {
            font-size: 1.05rem;
            color: #e6f0ff;
            margin-bottom: 18px;
            text-align: center;
        }

        .sidebar .nav-link {
            color: rgba(230, 240, 255, 0.9);
            padding: 10px 12px;
            border-radius: 8px;
            font-weight: 600;
            margin-bottom: 8px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .sidebar .nav-link small {
            color: rgba(230, 240, 255, 0.7);
            font-weight: 500;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.06);
            color: #fff;
            text-decoration: none;
        }

        /* Content wrapper (main) */
        .main {
            margin-left: var(--sidebar-width);
            padding: 28px;
            width: calc(100% - var(--sidebar-width));
        }

        /* small helpers - keep consistent look */
        .card-table {
            background: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(17, 24, 39, 0.06);
            padding: 16px;
            border: 1px solid rgba(15, 23, 42, 0.04);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                position: fixed;
                z-index: 1050;
                transition: transform .25s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
                padding: 16px;
                width: 100%;
            }
        }

        /* small visual tweaks for modals and forms */
        .modal-header {
            border-bottom: none;
        }

        .modal .modal-content {
            border-radius: 10px;
            overflow: hidden;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.92rem;
            color: #0f1724;
        }
    </style>

    @stack('styles')
</head>

<body>

    <div class="app-shell">
        <!-- Sidebar -->
        <aside class="sidebar d-flex flex-column">
            <!-- Header -->
            <div class="sidebar-header mb-3">
                <h4 class="mb-0"><i class="bi bi-clipboard-check me-2"></i> Kelola Absen</h4>
            </div>

            <!-- Navigation -->
            <nav class="nav flex-column flex-grow-1">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard') }}">
                    <span>🏠</span>
                    <div>
                        Dashboard<br><small>Ringkasan sistem</small>
                    </div>
                </a>

                <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}"
                    href="{{ route('user.dashboard') }}">
                    <span>👤</span>
                    <div>
                        Data User<br><small>Kelola akun & akses</small>
                    </div>
                </a>

                <a class="nav-link {{ request()->routeIs('karyawan.index') ? 'active' : '' }}"
                    href="{{ route('karyawan.index') }}">
                    <span>👨‍💼</span>
                    <div>
                        Data Karyawan<br><small>Informasi pegawai</small>
                    </div>
                </a>

                <a class="nav-link {{ request()->routeIs('absensi.index') ? 'active' : '' }}"
                    href="{{ route('absensi.index') }}">
                    <span>🕒</span>
                    <div>
                        Data Absensi<br><small>Rekap kehadiran</small>
                    </div>
                </a>
            </nav>

            <!-- Logout (sticky bottom) -->
            <div class="mt-auto pt-3 border-top">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent">
                        <span>🚪</span>
                        <div>
                            Logout<br><small>Keluar akun</small>
                        </div>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main area -->
        <main class="main">
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap 5 JS (Popper included) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Global sidebar toggle logic (for page button with id btnToggleSidebar)
        (function() {
            const btn = document.getElementById('btnToggleSidebar');
            const sidebar = document.querySelector('.sidebar');
            if (btn && sidebar) {
                btn.addEventListener('click', () => sidebar.classList.toggle('show'));
            }

            // Close sidebar after clicking a link (mobile)
            document.querySelectorAll('.sidebar .nav-link').forEach(a => {
                a.addEventListener('click', () => {
                    if (window.innerWidth < 992) document.querySelector('.sidebar').classList.remove(
                        'show');
                });
            });
        })();
    </script>

    @stack('scripts')
</body>

</html>
