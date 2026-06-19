<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Booking Ruang Meeting')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    {{-- Navbar --}}
    <nav class="bg-blue-700 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ route('home') }}" class="font-bold text-xl flex items-center gap-2">
                <i class="fas fa-calendar-check"></i> BookingRoom
            </a>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
                <a href="{{ route('ruangan.index') }}" class="hover:underline">Ruangan</a>

                @auth
                    <a href="{{ route('booking.index') }}" class="hover:underline">Booking Saya</a>
                    <div x-data="{ open: false }" class="relative">
    <button
        @click="open = !open"
        type="button"
        class="flex items-center gap-1 hover:underline"
    >
        <i class="fas fa-user-circle"></i>
        {{ auth()->user()->name }}
        <i class="fas fa-chevron-down text-xs"></i>
    </button>

    <div
        x-show="open"
        @click.outside="open = false"
        x-transition
        class="absolute right-0 top-full mt-2 w-48 bg-white text-gray-700 rounded-lg shadow-lg z-[9999]"
        style="display: none;"
    >
        <a href="{{ route('profil.index') }}" class="block px-4 py-2 hover:bg-gray-100">
            <i class="fas fa-user mr-2"></i> Profil Saya
        </a>

        @if(auth()->user()->hasRole('admin'))
        <a href="/admin" class="block px-4 py-2 hover:bg-gray-100">
            <i class="fas fa-cog mr-2"></i> Panel Admin
        </a>
        @endif

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button
                type="submit"
                class="w-full text-left px-4 py-2 hover:bg-gray-100 text-red-600"
            >
                <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </button>
        </form>
    </div>
</div>
                @else
                    <a href="{{ route('login') }}" class="hover:underline">Login</a>
                    <a href="{{ route('register') }}" class="bg-white text-blue-700 px-3 py-1 rounded font-semibold hover:bg-gray-100">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Flash Messages --}}
    <div class="max-w-7xl mx-auto px-4 mt-4 w-full">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-3">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-3">
                <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
            </div>
        @endif
    </div>

    {{-- Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-blue-800 text-white text-center py-4 text-sm mt-8">
        &copy; {{ date('Y') }} Sistem Booking Ruang Meeting. All rights reserved.
    </footer>
</body>
</html>
