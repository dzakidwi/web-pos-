<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Store</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">

    <!-- NAVBAR -->
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <!-- LOGO -->
            <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">
                MyStore
            </a>

            <!-- MENU -->
            <div class="flex gap-6 items-center">

                <a href="{{ route('home') }}" class="hover:text-blue-600 font-medium">
                    Home
                </a>

                <a href="{{ route('landing.products') }}" class="hover:text-blue-600 font-medium">
                    Shop
                </a>

                <a href="{{ route('about') }}" class="hover:text-blue-600 font-medium">
                    About
                </a>

                <a href="{{ route('testimonials') }}" class="hover:text-blue-600 font-medium">
                    Testimoni
                </a>

                <a href="{{ route('cart.index') }}" class="relative hover:text-blue-600 font-medium">

                    🛒 Cart

                    @if(session('cart'))
                        <span class="absolute -top-2 -right-3 bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                            {{ count(session('cart')) }}
                        </span>
                    @endif

                </a>

            </div>

        </div>
    </nav>

    <!-- CONTENT -->
    <div class="min-h-screen">

        {{ $slot }}

    </div>

    <!-- FOOTER -->
    <footer class="bg-gray-800 text-white text-center py-6 mt-10">
        <p>© {{ date('Y') }} MyStore. All rights reserved.</p>
    </footer>

</body>

</html>