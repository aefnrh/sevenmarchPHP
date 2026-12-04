<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dokter Dashboard') - Seven March Pet Care</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    <!-- Sidebar -->
    <aside class="fixed left-0 top-0 h-screen w-64 bg-blue-900 text-white transform -translate-x-full transition-transform duration-300 md:translate-x-0 z-50" id="doctorSidebar">
        <div class="p-6">
            <h1 class="text-xl font-bold text-blue-300 mb-6 flex items-center gap-2">
                <i data-lucide="user-md" class="w-6 h-6"></i> Dokter
            </h1>
        </div>
        <nav class="px-4 space-y-1">
            <a href="{{ route('doctor.dashboard') }}" class="flex items-center gap-3 px-4 py-3 bg-blue-800 rounded-lg text-blue-100 hover:bg-blue-700 transition-colors">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Dashboard
            </a>
            <a href="{{ route('doctor.schedules.index') }}" class="flex items-center gap-3 px-4 py-3 text-blue-200 hover:bg-blue-800 hover:text-white rounded-lg transition-colors">
                <i data-lucide="calendar" class="w-5 h-5"></i> Jadwal Pemeriksaan
            </a>
            <a href="{{ route('doctor.patients.index') }}" class="flex items-center gap-3 px-4 py-3 text-blue-200 hover:bg-blue-800 hover:text-white rounded-lg transition-colors">
                <i data-lucide="users" class="w-5 h-5"></i> Daftar Pasien
            </a>
            <a href="{{ route('doctor.medical-records.index') }}" class="flex items-center gap-3 px-4 py-3 text-blue-200 hover:bg-blue-800 hover:text-white rounded-lg transition-colors">
                <i data-lucide="file-text" class="w-5 h-5"></i> Rekam Medis
            </a>
            <a href="{{ route('doctor.profile') }}" class="flex items-center gap-3 px-4 py-3 text-blue-200 hover:bg-blue-800 hover:text-white rounded-lg transition-colors">
                <i data-lucide="user" class="w-5 h-5"></i> Profil
            </a>
        </nav>
        <div class="absolute bottom-0 w-full p-4 border-t border-blue-800">
            <form action="{{ route('logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 text-blue-200 hover:bg-blue-800 hover:text-white rounded-lg transition-colors">
                    <i data-lucide="log-out" class="w-5 h-5"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile menu button -->
    <button class="md:hidden fixed top-4 left-4 z-50 p-3 bg-blue-900 text-white rounded-lg shadow-lg" onclick="toggleSidebar()">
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
                <span class="text-sm text-gray-600">dr. {{ auth()->user()->name }}</span>
                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- Flash messages -->
        @if (session('success'))
            <div class="mb-6 p-4 bg-blue-100 border border-blue-400 text-blue-700 rounded-lg flex items-center gap-3">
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
            Seven March Pet Care - Dashboard Dokter
        </footer>
    </div>

    <script>
        lucide.createIcons();
        function toggleSidebar() {
            const sidebar = document.getElementById('doctorSidebar');
            sidebar.classList.toggle('-translate-x-full');
        }
    </script>
</body>
</html>