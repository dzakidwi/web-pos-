<x-landing-layout>


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">

    <div class="max-w-4xl mx-auto px-6 py-16">
        <div class="bg-white shadow rounded-xl p-10">
            <h1 class="text-3xl font-bold mb-4">
                {{ $product->name }}
            </h1>

            <p class="text-xl text-blue-600 mb-6">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>

            <p class="text-gray-600 mb-8">
                Stok tersedia: {{ $product->stock }}
            </p>

            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <button class="bg-blue-600 text-white px-6 py-3 rounded-lg w-full">
                    Tambah ke Keranjang
                </button>
            </form>
        </div>
    </div>
    <a href="{{ route('cart.index') }}" class="block text-center mt-4 bg-green-500 text-white px-6 py-3 rounded-lg">
        Lihat Keranjang
    </a>
</body>


</x-landing-layout>
