<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold">Dashboard POS</h1>

        <div class="mt-4">
            <a href="{{ route('products.index') }}"
               class="bg-blue-500 text-white px-4 py-2 rounded">
               Kelola Produk
            </a>
        </div>
    </div>
</x-app-layout>
<x-landing-layout>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>


    @if(session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
    @endif

    <h1>Daftar Produk</h1>

    <a href="{{ route('products.create') }}">Tambah Produk</a>

    <table border="1">
        <tr>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        @foreach($products as $product)
        <tr>
            <td>{{ $product->name }}</td>
            <td>{{ $product->price }}</td>
            <td>{{ $product->stock }}</td>
            <td>
                <a href="{{ route('products.edit', $product->id) }}">Edit</a>

                <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                    onsubmit="return confirm('Yakin mau hapus produk ini?')" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>

</body>
</x-landing-layout>



