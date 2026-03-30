<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Halaman Kasir</h1>

        @if(session('success'))
            <p class="text-green-600 mb-3">
                {{ session('success') }}
            </p>
        @endif

        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf

            <table class="w-full border">
                <tr>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Jumlah</th>
                </tr>

                @foreach($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>Rp {{ $product->price }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <input type="number"
                               name="products[{{ $product->id }}]"
                               min="0"
                               max="{{ $product->stock }}"
                               value="0"
                               class="border w-20">
                    </td>
                </tr>
                @endforeach
            </table>

            <button class="bg-green-500 text-white px-4 py-2 mt-4 rounded">
                Simpan Transaksi
            </button>
        </form>
    </div>
</x-app-layout>