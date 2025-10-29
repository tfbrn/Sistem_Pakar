@extends('layouts.app')

@section('title', 'Sistem Rekomendasi Lansia Sehat')

@section('content')
<style>
    .slideshow {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        overflow: hidden;
    }
    .slideshow img {
        position: absolute;
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0;
        animation: slideShow 18s infinite;
    }
    .slideshow img:nth-child(1) { animation-delay: 0s; }
    .slideshow img:nth-child(2) { animation-delay: 6s; }
    .slideshow img:nth-child(3) { animation-delay: 12s; }

    @keyframes slideShow {
        0% { opacity: 0; }
        10% { opacity: 1; }
        30% { opacity: 1; }
        40% { opacity: 0; }
        100% { opacity: 0; }
    }

    .overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.45);
        z-index: 0;
    }
</style>

<div class="slideshow">
    <img src="{{ asset('storage/image/lansia.png') }}" alt="Lansia berolahraga">
    <img src="{{ asset('storage/image/lansia1.jpg') }}" alt="Lansia senam">
    <img src="{{ asset('storage/image/lansia2.jpg') }}" alt="Rumah sakit modern">
</div>

<div class="overlay"></div>

<div class="min-h-screen flex flex-col justify-between text-white relative z-10">
    <div class="flex flex-col items-center justify-center text-center flex-grow px-6 py-20">
        <h1 class="text-5xl md:text-6xl font-extrabold mb-6 drop-shadow-lg animate-fadeIn">
            Sistem Cerdas Rekomendasi Olahraga & Vitamin Lansia
        </h1>
        <p class="text-lg md:text-2xl mb-10 text-gray-100 max-w-3xl leading-relaxed animate-fadeIn delay-300">
            Temukan rekomendasi <span class="font-semibold text-yellow-300">olahraga dan vitamin</span> terbaik
            berdasarkan kondisi kesehatan lansia agar tetap <span class="font-semibold">sehat dan bugar</span> setiap hari.
        </p>

        <div class="space-x-4 animate-fadeIn delay-500">
            <a href="{{ route('login') }}" class="bg-white text-blue-700 px-8 py-3 rounded-full font-semibold shadow-lg hover:bg-gray-100 transition duration-300 inline-block">
                <i class="fas fa-sign-in-alt mr-2"></i>Masuk
            </a>
            <a href="{{ route('register') }}" class="bg-transparent border-2 border-white text-white px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-blue-700 transition duration-300 inline-block">
                <i class="fas fa-user-plus mr-2"></i>Daftar
            </a>
        </div>
    </div>

    <footer class="text-center py-6 bg-black/40 backdrop-blur-md text-white text-sm">
        <p>© {{ date('Y') }} Sistem Rekomendasi Lansia Sehat — Bersama menjaga kesehatan lansia 💙</p>
    </footer>
</div>

<style>
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn {
  animation: fadeIn 1.2s ease-out forwards;
}
.delay-300 { animation-delay: 0.3s; }
.delay-500 { animation-delay: 0.5s; }
</style>
@endsection
