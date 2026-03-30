<div class="p-6 max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-4">Edit Produk</h1>

@if ($errors->any())
    <div style="background-color: #f8d7da; padding: 10px; margin-bottom: 10px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li style="color: red;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <form action="{{ route('products.update', $product->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block">Nama Produk</label>
            <input type="text" name="name"
                value="{{ $product->name }}"
                class="w-full border p-2 rounded">
        </div>

        <div>
            <label class="block">Harga</label>
            <input type="number" name="price"
                value="{{ $product->price }}"
                class="w-full border p-2 rounded">
        </div>

        <div>
            <label class="block">Stok</label>
            <input type="number" name="stock"
                value="{{ $product->stock }}"
                class="w-full border p-2 rounded">
        </div>

        <button class="bg-blue-500 text-white px-4 py-2 rounded">
            Update Produk
        </button>
    </form>
</div>