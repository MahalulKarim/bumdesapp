
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to POS System</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="antialiased bg-[#FDFDFC] text-[#1b1b18] min-h-screen flex items-center justify-center">

    <div class="container mx-auto px-6 py-12 flex flex-col items-center text-center">
        <div class="mb-8">
            <svg class="w-20 h-20 text-[#f53003]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                <line x1="3" y1="6" x2="21" y2="6"/>
                <path d="M16 10a4 4 0 0 1-8 0"/>
            </svg>
        </div>

        <h1 class="text-4xl font-bold mb-4">Selamat Datang di Sistem POS</h1>
        <p class="text-lg text-[#706f6c] mb-8 max-w-md">
            Kelola transaksi, inventaris, dan laporan penjualan Anda dengan mudah dan efisien.
        </p>

        <div class="flex gap-4">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-6 py-2 bg-black text-white rounded-md hover:bg-gray-800 transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-6 py-2 border border-gray-300 rounded-md hover:border-black transition">
                        Log in
                    </a>
                    {{-- @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-6 py-2 bg-[#f53003] text-white rounded-md hover:bg-red-700 transition">
                            Register
                        </a>
                    @endif --}}
                @endauth
            @endif
        </div>
    </div>

</body>