<x-landing-layout>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Produk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">

    <div class="max-w-7xl mx-auto px-6 py-12">
        <h2 class="text-3xl font-bold mb-10 text-center">Semua Produk</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($products as $product)
                <div class="bg-white shadow rounded-xl p-6">
                    <h4 class="text-xl font-semibold mb-2">
                        {{ $product->name }}
                    </h4>
                    <p class="text-gray-600 mb-4">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                    <a href="{{ route('landing.products.show', $product->id) }}" class="text-blue-600 font-semibold">
                        Detail →
                    </a>
                </div>
            @endforeach
        </div>
    </div>

</body>


</x-landing-layout>
