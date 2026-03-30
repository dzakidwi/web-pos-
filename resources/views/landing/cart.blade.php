<x-landing-layout>

    <head>
        <title>Keranjang</title>
        @vite(['resources/css/app.css'])
    </head>

    <body class="bg-gray-50">

        <div class="max-w-4xl mx-auto py-16">

            <h1 class="text-3xl font-bold mb-6">Keranjang Belanja</h1>

            @if(session('success'))
                <p class="text-green-600 mb-4">
                    {{ session('success') }}
                </p>
            @endif

            @if(count($cart) > 0)

                <table class="w-full border mb-6">
                    <tr class="bg-gray-200">
                        <th class="p-2">Produk</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Aksi</th>
                    </tr>

                    @foreach($cart as $id => $item)
                        <tr class="text-center border">
                            <td class="p-2">{{ $item['name'] }}</td>
                            <td>Rp {{ $item['price'] }}</td>
                            <td>{{ $item['quantity'] }}</td>

                            <td>
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    <button class="bg-red-500 text-white px-3 py-1 rounded">
                                        Hapus
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @endforeach

                </table>

                <a href="{{ route('checkout') }}" class="bg-green-500 text-white px-6 py-3 rounded">
                    Checkout
                </a>

            @else

                <p>Keranjang kosong bro 😅</p>

            @endif

        </div>

    </body>



</x-landing-layout>