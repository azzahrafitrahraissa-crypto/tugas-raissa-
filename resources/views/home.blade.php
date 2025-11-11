@extends('layouts.app')

@section('title', 'Beranda | FlowerBloom')

@section('content')

{{-- Hero Section --}}
<section id="home" class="relative h-[80vh] flex items-center justify-center text-center bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=1920&q=80');">
    <div class="bg-black bg-opacity-50 absolute inset-0"></div>
    <div class="relative z-10 max-w-2xl mx-auto text-white">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Keindahan Dalam Setiap Kelopak</h1>
        <p class="mb-6 text-lg">Temukan rangkaian bunga segar untuk momen spesial Anda di FlowerBloom.</p>
        <a href="#produk" class="flower-gradient-bg px-6 py-3 rounded-lg font-semibold hover-lift text-white">Lihat Koleksi</a>
    </div>
</section>

{{-- Produk Section --}}
<section id="produk" class="max-w-7xl mx-auto px-6 py-16">
    <h2 class="text-3xl font-bold text-center mb-10 flower-gradient-text">Koleksi Bunga Kami</h2>
    <div class="grid md:grid-cols-3 gap-8">
        @foreach([
            ['name' => 'Bouquet Mawar Merah', 'price' => 'Rp 250.000', 'img' => 'https://images.unsplash.com/photo-1591985917898-3cde7d3d4b82?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Lili Putih Elegan', 'price' => 'Rp 275.000', 'img' => 'https://images.unsplash.com/photo-1528825871115-3581a5387919?auto=format&fit=crop&w=800&q=80'],
            ['name' => 'Tulip Musim Semi', 'price' => 'Rp 300.000', 'img' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=800&q=80']
        ] as $product)
        <div class="bg-white rounded-2xl shadow-md overflow-hidden hover-lift">
            <img src="{{ $product['img'] }}" alt="{{ $product['name'] }}" class="w-full h-56 object-cover">
            <div class="p-5">
                <h3 class="font-semibold text-lg mb-2">{{ $product['name'] }}</h3>
                <p class="text-pink-600 font-medium mb-3">{{ $product['price'] }}</p>
                <a href="#order" class="flower-gradient-bg text-white px-4 py-2 rounded-lg font-semibold hover-lift block text-center">
                    Pesan Sekarang
                </a>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- Tentang Kami --}}
<section id="tentang" class="bg-pink-100 py-16">
    <div class="max-w-5xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-6 flower-gradient-text">Tentang FlowerBloom</h2>
        <p class="text-gray-700 leading-relaxed">
            FlowerBloom berdiri sejak 2015 dengan visi menghadirkan kebahagiaan melalui keindahan bunga. 
            Kami menyediakan rangkaian bunga segar dan elegan untuk segala momen — dari ulang tahun, pernikahan, hingga ucapan duka cita.
        </p>
    </div>
</section>

{{-- Kontak --}}
<section id="kontak" class="max-w-5xl mx-auto px-6 py-16 text-center">
    <h2 class="text-3xl font-bold mb-6 flower-gradient-text">Hubungi Kami</h2>
    <p class="mb-6">Pesan bunga impian Anda atau konsultasikan kebutuhan dekorasi bersama kami.</p>
    <a href="https://wa.me/6281234567890" target="_blank" class="flower-gradient-bg px-6 py-3 rounded-lg text-white font-semibold hover-lift">
        Chat via WhatsApp
    </a>
</section>

@endsection