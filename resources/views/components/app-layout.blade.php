<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Seven March Pet Care')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center py-4">
                <a href="{{ route('home') }}" class="font-bold text-xl text-green-600">
                    Seven March Pet Care
                </a>
                <div class="hidden md:flex items-center gap-6 mt-4 md:mt-0">
                    <a href="{{ route('informasi') }}" class="text-sm text-gray-600 hover:text-green-600 transition-colors">Informasi</a>
                    <a href="{{ route('layanan') }}" class="text-sm text-gray-600 hover:text-green-600 transition-colors">Layanan</a>
                    <a href="{{ route('dokter') }}" class="text-sm text-gray-600 hover:text-green-600 transition-colors">Dokter</a>
                    <a href="{{ route('kontak') }}" class="text-sm text-gray-600 hover:text-green-600 transition-colors">Kontak</a>
                    <a href="{{ route('reservasi') }}" class="text-sm text-green-600 hover:text-green-700 transition-colors font-medium">Reservasi</a>
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('doctor.dashboard') }}" class="text-sm text-gray-600 hover:text-green-600 transition-colors">Dashboard</a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-red-600 hover:text-red-700 transition-colors">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm font-medium">Masuk</a>
                    @endauth
                </div>
                <button class="md:hidden text-gray-600 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    {{ $slot }}

    <footer class="bg-white border-t border-gray-200 py-6 mt-auto">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-600">
                <p>© 2026 Seven March Pet Care. Hak cipta dilindungi.</p>
                <p>Jl. Pramuka No. 101, Purwawinangun, Kuningan, Jawa Barat 45512</p>
                <p>WhatsApp: 0877 8446 1160</p>
            </div>
        </div>
    </footer>
</body>
</html>