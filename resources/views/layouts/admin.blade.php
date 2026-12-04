<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - Seven March Pet Care</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    <!-- Sidebar -->
    <aside class="fixed left-0 top-0 h-screen w-64 bg-green-900 text-white transform -translate-x-full transition-transform duration-300 md:translate-x-0 z-50" id="adminSidebar">
        <div class="p-6">
            <h1 class="text-xl font-bold text-green-300 mb-6 flex items-center gap-2">
                <i data-lucide="paw" class="w-6 h-6"></i> Seven March
            </h1>
        </div>
        <nav class="px-4 space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 bg-green-800 rounded-lg text-green-100 hover:bg-green-700 transition-colors">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Dashboard
            </a>
            <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-3 px-4 py-3 text-green-200 hover:bg-green-800 hover:text-white rounded-lg transition-colors">
                <i data-lucide="users" class="w-5 h-5"></i> Data Pelanggan
            </a>
            <a href="{{ route('admin.pets.index') }}" class="flex items-center gap-3 px-4 py-3 text-green-200 hover:bg-green-800 hover:text-white rounded-lg transition-colors">
                <i data-lucide="dog" class="w-5 h-5"></i> Data Hewan
            </a>
            <a href="{{ route('admin.reservations.index') }}" class="flex items-center gap-3 px-4 py-3 text-green-200 hover:bg-green-800 hover:text-white rounded-lg transition-colors">
                <i data-lucide="calendar" class="w-5 h-5"></i> Reservasi
            </a>
            <a href="{{ route('admin.schedules.index') }}" class="flex items-center gap-3 px-4 py-3 text-green-200 hover:bg-green-800 hover:text-white rounded-lg transition-colors">
                <i data-lucide="clock" class="w-5 h-5"></i> Jadwal Dokter
            </a>
            <a href="{{ route('admin.doctors.index') }}" class="flex items-center gap-3 px-4 py-3 text-green-200 hover:bg-green-800 hover:text-white rounded-lg transition-colors">
                <i data-lucide="user-md" class="w-5 h-5"></i> Data Dokter
            </a>
            <a href="{{ route('admin.services.index') }}" class="flex items-center gap-3 px-4 py-3 text-green-200 hover:bg-green-800 hover:text-white rounded-lg transition-colors">
                <i data-lucide="package" class="w-5 h-5"></i> Layanan
            </a>
            <a href="{{ route('admin.medical-records.index') }}" class="flex items-center gap-3 px-4 py-3 text-green-200 hover:bg-green-800 hover:text-white rounded-lg transition-colors">
                <i data-lucide="file-text" class="w-5 h-5"></i> Rekam Medis
            </a>
            <a href="{{ route('admin.reports.customers') }}" class="flex items-center gap-3 px-4 py-3 text-green-200 hover:bg-green-800 hover:text-white rounded-lg transition-colors">
                <i data-lucide="bar-chart-3" class="w-5 h-5"></i> Laporan
            </a>
            <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-4 py-3 text-green-200 hover:bg-green-800 hover:text-white rounded-lg transition-colors">
                <i data-lucide="settings" class="w-5 h-5"></i> Pengaturan
            </a>
        </nav>
        <div class="absolute bottom-0 w-full p-4 border-t border-green-800">
            <form action="{{ route('logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 text-green-200 hover:bg-green-800 hover:text-white rounded-lg transition-colors">
                    <i data-lucide="log-out" class="w-5 h-5"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile sidebar overlay -->
    <div class="fixed inset-0 bg-black opacity-50 hidden md:hidden z-40" id="sidebarOverlay"></div>

    <!-- Mobile menu button -->
    <button class="md:hidden fixed top-4 left-4 z-50 p-3 bg-green-900 text-white rounded-lg shadow-lg" onclick="toggleSidebar()">
        <i data-lucide="menu" class="w-6 h-6"></i>
    </button>

    <!-- Main Content -->
    <div class="md:pl-64 p-4">
        <header class="bg-white shadow-sm border-b border-gray-100 p-6 flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold text-gray-900">@yield('pageTitle', 'Dashboard')</h2>
                <p class="text-sm text-gray-600">@yield('pageSubtitle')</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
                <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center text-white text-sm font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- Flash messages -->
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-center gap-3">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg flex items-center gap-3">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')

        <footer class="mt-8 pt-6 border-t border-gray-200 text-sm text-gray-500">
            Seven March Pet Care - Sistem Informasi Manajemen
        </footer>
    </div>

    <script>
        lucide.createIcons();
        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</body>
</html>