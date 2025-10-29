@extends('layouts.app')

@section('title', 'Petunjuk Penggunaan')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-6 text-center">Petunjuk Penggunaan Sistem</h1>

        <div class="space-y-6">
            <div class="border-l-4 border-blue-500 pl-4">
                <h3 class="text-xl font-semibold text-gray-800 mb-2">
                    <i class="fas fa-sign-in-alt text-blue-500 mr-2"></i>1. Login
                </h3>
                <p class="text-gray-600">
                    Masuk ke sistem menggunakan email dan password yang telah terdaftar. Jika belum memiliki akun, hubungi administrator untuk mendaftar.
                </p>
            </div>

            <div class="border-l-4 border-green-500 pl-4">
                <h3 class="text-xl font-semibold text-gray-800 mb-2">
                    <i class="fas fa-home text-green-500 mr-2"></i>2. Dashboard
                </h3>
                <p class="text-gray-600">
                    Setelah login, Anda akan diarahkan ke halaman dashboard. Di sini terdapat menu-menu utama yang dapat diakses seperti Petunjuk, Gejala & Solusi, dan About.
                </p>
            </div>

            <div class="border-l-4 border-purple-500 pl-4">
                <h3 class="text-xl font-semibold text-gray-800 mb-2">
                    <i class="fas fa-stethoscope text-purple-500 mr-2"></i>3. Gejala & Solusi
                </h3>
                <p class="text-gray-600">
                    Menu ini berisi informasi tentang berbagai gejala yang dapat dideteksi oleh sistem beserta solusi atau penanganannya.
                </p>
            </div>

            <div class="border-l-4 border-yellow-500 pl-4">
                <h3 class="text-xl font-semibold text-gray-800 mb-2">
                    <i class="fas fa-info-circle text-yellow-500 mr-2"></i>4. About
                </h3>
                <p class="text-gray-600">
                    Halaman ini berisi informasi tentang pengembang aplikasi dan tujuan dari sistem pakar ini.
                </p>
            </div>

            <div class="border-l-4 border-red-500 pl-4">
                <h3 class="text-xl font-semibold text-gray-800 mb-2">
                    <i class="fas fa-sign-out-alt text-red-500 mr-2"></i>5. Logout
                </h3>
                <p class="text-gray-600">
                    Setelah selesai menggunakan sistem, jangan lupa untuk logout demi keamanan akun Anda.
                </p>
            </div>
        </div>

        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <h4 class="font-semibold text-blue-800 mb-2">
                <i class="fas fa-lightbulb mr-2"></i>Tips Penggunaan
            </h4>
            <ul class="list-disc list-inside text-gray-700 space-y-2">
                <li>Pastikan koneksi internet stabil untuk pengalaman optimal</li>
                <li>Gunakan browser modern seperti Chrome, Firefox, atau Edge</li>
                <li>Jaga kerahasiaan password Anda</li>
                <li>Laporkan jika menemukan bug atau error pada sistem</li>
            </ul>
        </div>
    </div>
</div>
@endsection
