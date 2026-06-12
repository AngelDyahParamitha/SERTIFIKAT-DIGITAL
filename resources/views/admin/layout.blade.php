<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sertifikat Manager | Monitoring Sertifikasi Digital')</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('icon.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('icon.png') }}" type="image/png">

    <!-- PWA Meta Tags -->
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#37C3D9">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Sertifikat Manager">
    <link rel="apple-touch-icon" href="{{ asset('icon-192x192.png') }}">
    <meta name="description" content="Sistem Notifikasi Otomatis untuk Manajemen Masa Aktif Sertifikat Digital">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    {{-- DataTables CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        /* Font Setup */
        body {
            font-family: 'Cerebri Sans', 'Poppins', sans-serif;
            background-color: #f5f7fb;
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            width: 220px;
            background: #37C3D9;
            /* Cyan/Teal requested */
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            padding-top: 20px;
            transition: 0.3s;
        }

        .sidebar h4 {
            text-align: center;
            font-weight: 700;
            /* Bolder header */
            color: #ffffff;
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .sidebar a {
            color: #ffffff;
            /* White text on cyan looks better */
            padding: 12px 18px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: 0.2s;
            font-size: 0.95rem;
            /* slightly larger */
            font-weight: 500;
            border-radius: 8px;
            margin: 4px 12px;
        }

        /* Hover & Active State */
        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.2);
            /* Semi-transparent white */
            color: #fff;
            backdrop-filter: blur(5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .sidebar hr {
            border-color: rgba(255, 255, 255, 0.4);
            margin: 15px 12px;
        }

        /* Main */
        .main-content {
            margin-left: 220px;
            min-height: 100vh;
            background: #f5f7fb;
            transition: 0.3s;
        }

        /* Topbar */
        .topbar {
            background: #ffffff;
            padding: 14px 22px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 10;
        }


        .topbar h5 {
            font-weight: 600;
            color: #1e293b;
            font-size: 1.05rem;
            margin: 0;
        }

        .topbar span {
            font-size: 14.5px;
            color: #475569;
        }


        .ctrl-btn.close-btn {
            background: #fee2e2;
            color: #ef4444;
        }

        .ctrl-btn.close-btn:hover {
            background: #ef4444;
            color: white;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
        }

        .container-fluid {
            padding: 25px;
        }

        /* Card style untuk halaman isi */
        .card-custom {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            background: #ffffff;
        }

        .card-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
        }

        /* Buttons */
        .btn {
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 500;
            transition: all 0.2s;
            border: none;
        }

        .btn-primary {
            background-color: #37C3D9;
            color: #fff;
        }

        .btn-primary:hover {
            background-color: #2bb0c4;
            box-shadow: 0 4px 12px rgba(55, 195, 217, 0.4);
        }

        .btn-success {
            background-color: #10b981;
        }

        .btn-success:hover {
            background-color: #059669;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }

        .btn-warning {
            background-color: #f59e0b;
            color: white !important;
        }

        .btn-warning:hover {
            background-color: #d97706;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
        }

        .btn-danger {
            background-color: #ef4444;
        }

        .btn-danger:hover {
            background-color: #dc2626;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
        }

        /* Tables */
        .table thead th {
            background-color: #f1f5f9;
            color: #475569;
            font-weight: 600;
            border-bottom: 2px solid #e2e8f0;
            padding: 12px;
            text-transform: uppercase;
            /* Modern touch */
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        .table tbody td {
            vertical-align: middle;
            padding: 12px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        .table-responsive {
            border-radius: 12px;
            /* Dihapus overflow hidden karena menyebabkan border Search terpotong */
            overflow-x: auto;
        }

        /* Wrapper DataTables agar bayangan/border tidak terpotong */
        .dataTables_wrapper {
            padding: 5px;
            overflow: visible !important;
        }

        /* Jarak untuk Pagination & Info DataTables */
        .dataTables_info, .dataTables_paginate {
            margin-top: 15px !important;
            margin-bottom: 10px;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Fix DataTables Search Input Box */
        div.dataTables_wrapper div.dataTables_filter input[type="search"] {
            -webkit-appearance: none !important;
            border-radius: 6px;
            border: 1px solid #ced4da;
            outline: none;
            box-shadow: none !important;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        div.dataTables_wrapper div.dataTables_filter input[type="search"]:focus {
            border-color: #37C3D9;
            box-shadow: 0 0 0 0.25rem rgba(55, 195, 217, 0.25) !important;
        }

        /* Responsive Layout Settings */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
            backdrop-filter: blur(2px);
        }

        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 1000;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar-overlay.show {
                display: block;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="text-center mb-4 px-3">
            <img src="{{ asset('icon.png') }}" alt="App Logo" class="img-fluid"
                style="max-width: 85px; filter: brightness(0) invert(1) drop-shadow(0 4px 10px rgba(0,0,0,0.2));">
            <h6 class="mt-3 text-white fw-bold">Sertifikat<br>Manager</h6>
        </div>
        <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-door"></i> Dashboard
        </a>
        <a href="{{ route('pengguna.index') }}" class="{{ request()->is('pengguna*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Pegawai
        </a>
        <a href="{{ route('sertifikat.index') }}" class="{{ request()->is('sertifikat*') ? 'active' : '' }}">
            <i class="bi bi-award"></i> Sertifikat
        </a>
        <a href="{{ route('notifikasi.index') }}" class="{{ request()->is('notifikasi*') ? 'active' : '' }}">
            <i class="bi bi-bell"></i> Notifikasi
        </a>
        <hr>
        {{-- Logout dengan konfirmasi --}}
        <a href="#" id="logoutBtn">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
        <hr>
        {{-- Tombol Install PWA (disembunyikan secara default, muncul jika PWA bisa diinstall) --}}
        <a href="#" id="installPwaBtn" style="display: none;">
            <i class="bi bi-phone-fill"></i> Install App
        </a>
    </div>

    <!-- Overlay for mobile sidebar -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Main content -->
    <div class="main-content">
        <div class="topbar">
            <div class="d-flex align-items-center">
                <button class="btn btn-light d-lg-none me-3 border shadow-sm" id="sidebarToggle" style="-webkit-app-region: no-drag;">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0">@yield('header', 'Dashboard Admin')</h5>
            </div>
            <div class="d-flex align-items-center">
                <span>Halo, <strong>{{ Session::get('admin_nama') ?? 'Admin' }}</strong> 👋</span>
            </div>
        </div>

        <div class="container-fluid">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    {{-- jQuery & DataTables & SweetAlert2 JS --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('scripts')

    <script>

        // =============================================
        // TOGGLE SIDEBAR MOBILE
        // =============================================
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.add('show');
                overlay.classList.add('show');
            });
        }
        if (overlay) {
            overlay.addEventListener('click', () => {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            });
        }

        // =============================================
        // LOGOUT: Konfirmasi sesuai skenario use case
        // =============================================
        document.getElementById('logoutBtn').addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Keluar dari Sistem?',
                text: 'Anda akan keluar dari sesi ini.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '{{ route("logout") }}';
                }
            });
        });

        // =============================================
        // PWA: Service Worker + Install Prompt + Push Notification
        // =============================================
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', async () => {
                try {
                    const registration = await navigator.serviceWorker.register('/sw.js');
                    console.log('[PWA] Service Worker terdaftar:', registration.scope);

                    // Minta izin push notification setelah SW terdaftar
                    await requestPushPermission(registration);
                } catch (error) {
                    console.warn('[PWA] Service Worker gagal didaftarkan:', error);
                }
            });
        }

        // =============================================
        // PWA INSTALL PROMPT
        // =============================================
        let deferredPrompt;
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            const installBtn = document.getElementById('installPwaBtn');
            if (installBtn) installBtn.style.display = 'flex';
        });

        const installBtn = document.getElementById('installPwaBtn');
        if (installBtn) {
            installBtn.addEventListener('click', async (e) => {
                e.preventDefault();
                if (deferredPrompt) {
                    deferredPrompt.prompt();
                    const { outcome } = await deferredPrompt.userChoice;
                    console.log('[PWA] Install outcome:', outcome);
                    deferredPrompt = null;
                    installBtn.style.display = 'none';
                }
            });
        }

        window.addEventListener('appinstalled', () => {
            console.log('[PWA] Aplikasi berhasil diinstall!');
            const installBtn = document.getElementById('installPwaBtn');
            if (installBtn) installBtn.style.display = 'none';
        });

        // =============================================
        // PUSH NOTIFICATION: Request permission & subscribe
        // =============================================
        async function requestPushPermission(registration) {
            if (!('PushManager' in window)) {
                console.log('[Push] Browser tidak mendukung Push Notification.');
                return;
            }

            try {
                const permission = await Notification.requestPermission();
                if (permission === 'granted') {
                    console.log('[Push] Izin push notification diberikan.');
                    await subscribePushNotification(registration);
                } else {
                    console.log('[Push] Izin push notification ditolak.');
                }
            } catch (error) {
                console.warn('[Push] Gagal meminta izin:', error);
            }
        }

        async function subscribePushNotification(registration) {
            try {
                const vapidPublicKey = '{{ env("VAPID_PUBLIC_KEY", "") }}';
                if (!vapidPublicKey) {
                    console.log('[Push] VAPID Public Key belum dikonfigurasi.');
                    return;
                }

                const existingSubscription = await registration.pushManager.getSubscription();
                if (existingSubscription) {
                    console.log('[Push] Sudah berlangganan push notification.');
                    return;
                }

                const applicationServerKey = urlBase64ToUint8Array(vapidPublicKey);
                const subscription = await registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: applicationServerKey
                });

                // Kirim subscription ke server untuk disimpan
                await fetch('/push/subscribe', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(subscription)
                });

                console.log('[Push] Berhasil berlangganan push notification.');
            } catch (error) {
                console.warn('[Push] Gagal subscribe push notification:', error);
            }
        }

        function urlBase64ToUint8Array(base64String) {
            const padding = '='.repeat((4 - base64String.length % 4) % 4);
            const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
            const rawData = window.atob(base64);
            const outputArray = new Uint8Array(rawData.length);
            for (let i = 0; i < rawData.length; ++i) {
                outputArray[i] = rawData.charCodeAt(i);
            }
            return outputArray;
        }
    </script>
</body>

</html>