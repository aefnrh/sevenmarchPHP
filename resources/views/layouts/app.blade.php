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

    @yield('content')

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