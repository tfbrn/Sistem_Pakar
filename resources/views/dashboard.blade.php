@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="min-h-screen bg-cover bg-center bg-no-repeat"
     style="background-image: url('{{ asset('storage/image/lansia2.jpg') }}');">

    <div class="min-h-screen bg-black bg-opacity-50">
        <div class="max-w-7xl mx-auto px-4 py-12">

            @if(session('success'))
            <div class="bg-green-500 text-white px-6 py-4 rounded-lg mb-6 shadow-lg flex items-center">
                <i class="fas fa-check-circle text-2xl mr-3"></i>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
            @endif

            <div class="text-center text-white mb-12">
                <h1 class="text-5xl font-bold mb-4">Rekomendasi Obat Dan Vitamin Lansia</h1>
                <p class="text-xl">Selamat datang, {{ Auth::user()->name }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card Petunjuk -->
                <a href="{{ route('petunjuk') }}" class="bg-white rounded-lg shadow-xl p-8 hover:shadow-2xl transform hover:scale-105 transition duration-300">
                    <div class="text-center">
                        <div class="bg-blue-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-book text-4xl text-blue-600"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Petunjuk Penggunaan</h3>
                        <p class="text-gray-600">Pelajari cara menggunakan sistem</p>
                    </div>
                </a>

                <!-- Card Gejala & Solusi -->
                <a href="{{ route('gejala.solusi') }}" class="bg-white rounded-lg shadow-xl p-8 hover:shadow-2xl transform hover:scale-105 transition duration-300">
                    <div class="text-center">
                        <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-stethoscope text-4xl text-green-600"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Gejala & Solusi</h3>
                        <p class="text-gray-600">Lihat daftar gejala dan solusinya</p>
                    </div>
                </a>

                <!-- Card About -->
                <a href="{{ route('about') }}" class="bg-white rounded-lg shadow-xl p-8 hover:shadow-2xl transform hover:scale-105 transition duration-300">
                    <div class="text-center">
                        <div class="bg-purple-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-info-circle text-4xl text-purple-600"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Tentang Pengembang</h3>
                        <p class="text-gray-600">Informasi tentang pengembang</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
