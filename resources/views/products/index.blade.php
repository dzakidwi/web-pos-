<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Produk
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 text-green-600">
                    {{ session('success') }}
                </div>
            @endif

            <a href="{{ route('products.create') }}" 
               class="px-4 py-2 bg-blue-500 text-white rounded">
               + Tambah Produk
            </a>

            <div class="mt-4 bg-white shadow-sm sm:rounded-lg p-6">
                <table class="w-full border">
                    <thead>
                        <tr class="border-b">
                            <th class="p-2">No</th>
                            <th class="p-2">Nama</th>
                            <th class="p-2">Harga</th>
                            <th class="p-2">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $index => $product)
                            <tr class="border-b">
                                <td class="p-2">{{ $index + 1 }}</td>
                                <td class="p-2">{{ $product->name }}</td>
                                <td class="p-2">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="p-2">{{ $product->stock }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center p-4">
                                    Belum ada produk
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>