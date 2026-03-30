<x-landing-layout>

    <!-- HERO -->
    <section
        class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-blue-600 to-purple-600 text-white py-32">

        <div class="absolute top-0 left-0 w-72 h-72 bg-purple-500 blur-3xl opacity-30 rounded-full"></div>
        <div class="absolute bottom-0 right-0 w-72 h-72 bg-blue-400 blur-3xl opacity-30 rounded-full"></div>

        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

            <div>

                <h1 class="text-6xl font-extrabold leading-tight mb-6">
                    Bangun Toko Online <br>
                    <span class="text-yellow-300">Level Startup</span>
                </h1>

                <p class="text-blue-100 mb-8 text-lg">
                    Platform e-commerce modern dengan dashboard powerful
                    dan sistem pembayaran otomatis.
                </p>

                <div class="flex gap-4">

                    <a href="{{ route('landing.products') }}"
                        class="bg-white text-indigo-600 px-8 py-4 rounded-xl font-bold shadow hover:scale-105 transition">
                        Mulai Belanja
                    </a>

                    <a href="#pricing"
                        class="border border-white px-8 py-4 rounded-xl font-bold hover:bg-white hover:text-indigo-600 transition">
                        Lihat Harga
                    </a>

                </div>

            </div>

            <div class="flex justify-center">

                <img src="https://illustrations.popsy.co/gray/web-design.svg" class="w-[420px] animate-float">

            </div>

        </div>

    </section>



    <!-- TRUSTED BY -->
    <section class="py-16 bg-white text-center">

        <h3 class="text-gray-500 mb-10 font-semibold">
            Trusted by companies
        </h3>

        <div class="flex justify-center gap-12 text-gray-400 text-xl font-bold">

            <span>Google</span>
            <span>Tokopedia</span>
            <span>Shopee</span>
            <span>Gojek</span>
            <span>Grab</span>

        </div>

    </section>



    <!-- FEATURES -->
    <section class="py-24 bg-gray-50">

        <div class="max-w-7xl mx-auto px-6 text-center">

            <h2 class="text-4xl font-bold mb-16">
                Kenapa Platform Kami?
            </h2>

            <div class="grid md:grid-cols-3 gap-12">

                <div class="bg-white p-8 rounded-xl shadow hover:shadow-xl transition">

                    <h3 class="text-xl font-semibold mb-4">
                        Payment Gateway
                    </h3>

                    <p class="text-gray-600">
                        Terintegrasi dengan Midtrans untuk pembayaran otomatis.
                    </p>

                </div>

                <div class="bg-white p-8 rounded-xl shadow hover:shadow-xl transition">

                    <h3 class="text-xl font-semibold mb-4">
                        Dashboard Admin
                    </h3>

                    <p class="text-gray-600">
                        Kelola produk dan transaksi dengan mudah.
                    </p>

                </div>

                <div class="bg-white p-8 rounded-xl shadow hover:shadow-xl transition">

                    <h3 class="text-xl font-semibold mb-4">
                        Mobile Friendly
                    </h3>

                    <p class="text-gray-600">
                        Desain responsif untuk semua perangkat.
                    </p>

                </div>

            </div>

        </div>

    </section>



    <!-- STATISTICS -->
    <section class="py-24 bg-white">

        <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-12 text-center">

            <div>

                <h3 class="text-5xl font-bold text-blue-600 counter">1000</h3>
                <p class="text-gray-500">Users</p>

            </div>

            <div>

                <h3 class="text-5xl font-bold text-blue-600 counter">500</h3>
                <p class="text-gray-500">Produk</p>

            </div>

            <div>

                <h3 class="text-5xl font-bold text-blue-600 counter">10000</h3>
                <p class="text-gray-500">Transaksi</p>

            </div>

        </div>

    </section>



    <!-- PRODUK -->
    <section class="py-24 bg-gray-50">

        <div class="max-w-7xl mx-auto px-6">

            <h2 class="text-4xl font-bold text-center mb-16">
                Produk Terbaru
            </h2>

            <div class="grid md:grid-cols-3 gap-10">

                @foreach($products as $product)

                    <div class="bg-white rounded-xl shadow hover:shadow-2xl transition">

                        <div class="h-56 bg-gray-200">

                            @if($product->image)

                                <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover">

                            @endif

                        </div>

                        <div class="p-6">

                            <h3 class="text-xl font-semibold mb-2">
                                {{ $product->name }}
                            </h3>

                            <p class="text-blue-600 font-bold text-lg mb-4">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>

                            <a href="{{ route('landing.products.show', $product->id) }}"
                                class="block text-center bg-blue-600 text-white py-2 rounded-lg">
                                Detail
                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </section>



    <!-- PRICING -->
    <section id="pricing" class="py-24 bg-white">

        <div class="max-w-7xl mx-auto px-6 text-center">

            <h2 class="text-4xl font-bold mb-16">
                Pricing
            </h2>

            <div class="grid md:grid-cols-3 gap-10">

                <div class="bg-gray-50 p-10 rounded-xl shadow">

                    <h3 class="text-xl font-bold mb-4">Basic</h3>

                    <p class="text-4xl font-bold mb-6">Gratis</p>

                    <ul class="text-gray-600 space-y-2 mb-6">
                        <li>10 Produk</li>
                        <li>Dashboard</li>
                        <li>Email Support</li>
                    </ul>

                    <button class="bg-blue-600 text-white px-6 py-3 rounded-lg w-full">
                        Mulai
                    </button>

                </div>

                <div class="bg-white p-10 rounded-xl shadow border-2 border-blue-600">

                    <h3 class="text-xl font-bold mb-4">Pro</h3>

                    <p class="text-4xl font-bold mb-6">Rp99k</p>

                    <ul class="text-gray-600 space-y-2 mb-6">
                        <li>Produk Unlimited</li>
                        <li>Payment Gateway</li>
                        <li>Analytics</li>
                    </ul>

                    <button class="bg-blue-600 text-white px-6 py-3 rounded-lg w-full">
                        Pilih
                    </button>

                </div>

                <div class="bg-gray-50 p-10 rounded-xl shadow">

                    <h3 class="text-xl font-bold mb-4">Business</h3>

                    <p class="text-4xl font-bold mb-6">Rp199k</p>

                    <ul class="text-gray-600 space-y-2 mb-6">
                        <li>API Access</li>
                        <li>Priority Support</li>
                        <li>All Features</li>
                    </ul>

                    <button class="bg-blue-600 text-white px-6 py-3 rounded-lg w-full">
                        Mulai
                    </button>

                </div>

            </div>

        </div>

    </section>



    <!-- CTA -->
    <section class="py-24 bg-blue-600 text-white text-center">

        <h2 class="text-4xl font-bold mb-6">
            Mulai Bisnis Online Kamu
        </h2>

        <p class="mb-8 text-blue-100">
            Bangun toko online modern sekarang juga.
        </p>

        <a href="{{ route('landing.products') }}" class="bg-white text-blue-600 px-8 py-4 rounded-xl font-bold">
            Lihat Produk
        </a>

    </section>



</x-landing-layout>