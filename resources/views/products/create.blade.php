<h1>Tambah Produk</h1>

@if ($errors->any())
    <div style="background-color: #f8d7da; padding: 10px; margin-bottom: 10px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li style="color: red;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('products.store') }}" method="POST">
    @csrf

    <label>Nama Produk</label><br>
    <input type="text" name="name"><br><br>

    <label>Harga</label><br>
    <input type="number" name="price"><br><br>

    <label>Stok</label><br>
    <input type="number" name="stock"><br><br>

    <button type="submit">Simpan</button>
</form>