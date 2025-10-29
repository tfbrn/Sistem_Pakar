@extends('layouts.app')

@section('title', 'Tentang Pengembang')

@section('content')
<div class="min-h-screen bg-gray-100 py-12 px-6">
    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-lg p-10">
        <h1 class="text-4xl font-bold text-center text-gray-800 mb-10">Tentang Pengembang</h1>

        {{-- Dosen Pembimbing --}}
        <div class="mb-16">
            <h2 class="text-2xl font-semibold text-gray-700 mb-6 text-center">Dosen Pembimbing</h2>
            <div class="flex justify-center">
                <div class="bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl p-6 text-center text-white shadow-md w-80">
                    <img src="{{ asset('storage/image/y.png') }}"
                         alt="Dosen Pembimbing"
                         class="w-40 h-40 mx-auto rounded-full object-cover mb-4 border-4 border-white shadow-lg">
                    <h3 class="text-2xl font-bold">Yumarlin MZ, S.Kom., M.Pd., M.Kom.</h3>
                    <p class="text-sm text-gray-200 mb-3">Dosen Pembimbing</p>
                    <p class="text-gray-100 mb-2"><i class="fas fa-university mr-2"></i>Universitas Janabadra</p>
                </div>
            </div>
        </div>

        {{-- Tim Mahasiswa --}}
        <div>
            <h2 class="text-2xl font-semibold text-gray-700 mb-8 text-center">Tim Mahasiswa Pengembang</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Mahasiswa 1 --}}
                <div class="bg-white border rounded-2xl shadow-md p-6 text-center">
                    <img src="{{ asset('storage/image/kayon.png') }}"
                         alt="Mahasiswa 1"
                         class="w-32 h-32 mx-auto rounded-full object-cover mb-4 border-4 border-blue-500">
                    <h3 class="text-xl font-semibold text-gray-800">Alvian Damarjati</h3>
                    <p class="text-gray-600 mb-2">Mahasiswa Informatika</p>
                </div>

                {{-- Mahasiswa 2 --}}
                <div class="bg-white border rounded-2xl shadow-md p-6 text-center">
                    <img src="{{ asset('storage/image/rizky.png') }}"
                         alt="Mahasiswa 2"
                         class="w-32 h-32 mx-auto rounded-full object-cover mb-4 border-4 border-purple-500">
                    <h3 class="text-xl font-semibold text-gray-800">Rizky Fadhilah</h3>
                    <p class="text-gray-600 mb-2">Mahasiswa Informatika</p>
                </div>

                {{-- Mahasiswa 3 --}}
                <div class="bg-white border rounded-2xl shadow-md p-6 text-center">
                    <img src="{{ asset('storage/image/tio.png') }}"
                         alt="Mahasiswa 3"
                         class="w-32 h-32 mx-auto rounded-full object-cover mb-4 border-4 border-pink-500">
                    <h3 class="text-xl font-semibold text-gray-800">Tio Febrian</h3>
                    <p class="text-gray-600 mb-2">Mahasiswa Informatika</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
