@extends('layouts.app')

@section('title', 'Gejala & Solusi')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-12">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-8 text-center">Daftar Gejala dan Solusi</h1>

        <div class="mb-6">
            <input type="text" id="searchInput" placeholder="Cari gejala atau solusi..."
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="space-y-6" id="gejalaSolusiContainer">
            <!-- Hipertensi & Kolesterol Tinggi -->
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition gejala-item">
                <div class="flex items-start">
                    <div class="bg-red-100 w-12 h-12 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                        <i class="fas fa-heartbeat text-red-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Hipertensi & Kolesterol Tinggi</h3>
                        <p class="text-gray-600 mb-4">
                            Gejala: tekanan darah tinggi, nyeri kepala, pusing, kelelahan, mudah lelah saat beraktivitas.
                        </p>
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
                            <h4 class="font-semibold text-green-800 mb-2">
                                <i class="fas fa-check-circle mr-2"></i>Solusi:
                            </h4>
                            <ul class="list-disc list-inside text-gray-700 space-y-1">
                                <li>Kontrol pola makan rendah garam dan lemak</li>
                                <li>Olahraga ringan rutin, seperti jalan kaki atau senam lansia</li>
                                <li>Rutin cek tekanan darah dan kolesterol</li>
                                <li>Minum obat sesuai resep dokter</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Osteoporosis & Nyeri Sendi -->
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition gejala-item">
                <div class="flex items-start">
                    <div class="bg-orange-100 w-12 h-12 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                        <i class="fas fa-bone text-orange-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Osteoporosis & Nyeri Sendi</h3>
                        <p class="text-gray-600 mb-4">
                            Gejala: nyeri sendi, kaku di pagi hari, kesulitan bergerak, risiko patah tulang meningkat.
                        </p>
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
                            <h4 class="font-semibold text-green-800 mb-2">
                                <i class="fas fa-check-circle mr-2"></i>Solusi:
                            </h4>
                            <ul class="list-disc list-inside text-gray-700 space-y-1">
                                <li>Olahraga ringan seperti stretching dan senam lansia</li>
                                <li>Konsumsi kalsium dan vitamin D sesuai anjuran</li>
                                <li>Fisioterapi jika perlu</li>
                                <li>Hindari jatuh dan cedera</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Diabetes -->
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition gejala-item">
                <div class="flex items-start">
                    <div class="bg-blue-100 w-12 h-12 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                        <i class="fas fa-syringe text-blue-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Diabetes</h3>
                        <p class="text-gray-600 mb-4">
                            Gejala: sering haus, sering buang air kecil, lemas, berat badan menurun, luka sulit sembuh.
                        </p>
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
                            <h4 class="font-semibold text-green-800 mb-2">
                                <i class="fas fa-check-circle mr-2"></i>Solusi:
                            </h4>
                            <ul class="list-disc list-inside text-gray-700 space-y-1">
                                <li>Kontrol gula darah secara rutin</li>
                                <li>Pola makan seimbang rendah gula</li>
                                <li>Olahraga ringan secara teratur</li>
                                <li>Minum obat atau insulin sesuai resep dokter</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gangguan Tidur & Kelelahan -->
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition gejala-item">
                <div class="flex items-start">
                    <div class="bg-purple-100 w-12 h-12 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                        <i class="fas fa-bed text-purple-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Gangguan Tidur & Kelelahan</h3>
                        <p class="text-gray-600 mb-4">
                            Gejala: sulit tidur, sering terbangun, lemas di siang hari, mood mudah berubah.
                        </p>
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
                            <h4 class="font-semibold text-green-800 mb-2">
                                <i class="fas fa-check-circle mr-2"></i>Solusi:
                            </h4>
                            <ul class="list-disc list-inside text-gray-700 space-y-1">
                                <li>Atur jadwal tidur rutin</li>
                                <li>Hindari konsumsi kafein di sore/malam hari</li>
                                <li>Olahraga ringan di pagi hari</li>
                                <li>Ciptakan lingkungan tidur nyaman</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Penurunan Fungsi Kognitif -->
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition gejala-item">
                <div class="flex items-start">
                    <div class="bg-yellow-100 w-12 h-12 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                        <i class="fas fa-brain text-yellow-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Penurunan Fungsi Kognitif</h3>
                        <p class="text-gray-600 mb-4">
                            Gejala: lupa, kesulitan berkonsentrasi, lambat memahami informasi baru.
                        </p>
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
                            <h4 class="font-semibold text-green-800 mb-2">
                                <i class="fas fa-check-circle mr-2"></i>Solusi:
                            </h4>
                            <ul class="list-disc list-inside text-gray-700 space-y-1">
                                <li>Lakukan latihan otak (puzzle, membaca, belajar hal baru)</li>
                                <li>Pola tidur dan nutrisi seimbang</li>
                                <li>Olahraga ringan untuk meningkatkan aliran darah ke otak</li>
                                <li>Konsultasi ke dokter jika gejala berat</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gangguan Pencernaan -->
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition gejala-item">
                <div class="flex items-start">
                    <div class="bg-green-100 w-12 h-12 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                        <i class="fas fa-stomach text-green-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Gangguan Pencernaan</h3>
                        <p class="text-gray-600 mb-4">
                            Gejala: perut kembung, mual, sulit buang air besar atau diare, nyeri perut.
                        </p>
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
                            <h4 class="font-semibold text-green-800 mb-2">
                                <i class="fas fa-check-circle mr-2"></i>Solusi:
                            </h4>
                            <ul class="list-disc list-inside text-gray-700 space-y-1">
                                <li>Pola makan sehat tinggi serat</li>
                                <li>Cukup minum air putih</li>
                                <li>Hindari makanan pedas atau berlemak</li>
                                <li>Konsultasi dokter jika gejala berlanjut</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div id="noResults" class="text-center py-8 hidden">
            <i class="fas fa-search text-gray-400 text-6xl mb-4"></i>
            <p class="text-gray-600 text-lg">Tidak ada hasil yang ditemukan</p>
        </div>
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const items = document.querySelectorAll('.gejala-item');
        let hasResults = false;

        items.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (text.includes(searchValue)) {
                item.style.display = 'block';
                hasResults = true;
            } else {
                item.style.display = 'none';
            }
        });

        document.getElementById('noResults').classList.toggle('hidden', hasResults);
    });
</script>
@endsection
