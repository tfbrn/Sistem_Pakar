<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Pakar')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    @auth
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <h1 class="text-xl font-bold text-gray-800">LansiaSehat</h1>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-blue-600">
                        <i class="fas fa-home mr-2"></i>Dashboard
                    </a>
                    <a href="{{ route('petunjuk') }}" class="text-gray-700 hover:text-blue-600">
                        <i class="fas fa-book mr-2"></i>Petunjuk
                    </a>
                    <a href="{{ route('gejala.solusi') }}" class="text-gray-700 hover:text-blue-600">
                        <i class="fas fa-stethoscope mr-2"></i>Gejala & Solusi
                    </a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-600">
                        <i class="fas fa-info-circle mr-2"></i>About
                    </a>
                    @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="text-purple-600 hover:text-purple-800 font-semibold">
                        <i class="fas fa-shield-alt mr-2"></i>Admin Panel
                    </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
    @endauth

    <!-- Content -->
    <main class="@auth py-8 @endauth">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; 2024 Sistem Pakar. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
