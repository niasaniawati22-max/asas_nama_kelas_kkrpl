<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Informasi Digital Siswa - SMKN 4 Tasikmalaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            background: linear-gradient(180deg, #1e40af 0%, #3b82f6 100%);
        }
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .jurusan-card:hover {
            transform: translateY(-4px);
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }
        .active-link {
            background-color: rgba(255,255,255,0.2);
            border-left: 3px solid white;
        }
    </style>
</head>
<body class="min-h-screen">
    <div class="flex max-w-5xl mx-auto py-6 px-4">
        
        <!-- === SIDEBAR === -->
        <div class="sidebar w-64 rounded-xl text-white p-5 mr-6 shrink-0">
            <!-- Logo & Sekolah -->
            <div class="text-center mb-8">
                <img src="https://via.placeholder.com/80" alt="Logo SMKN 4 Tasikmalaya" class="mx-auto mb-2 rounded-full bg-white p-1">
                <h3 class="font-bold text-lg">SMKN 4</h3>
                <p class="text-sm text-blue-100">TASIKMALAYA</p>
            </div>

            <!-- Menu Navigasi -->
            <nav class="space-y-2">
                <a href="#" class="flex items-center gap-3 py-2 px-3 rounded hover:bg-white/10">
                    <i class="fa fa-home"></i>
                    <span>Beranda</span>
                </a>
                <a href="#" class="flex items-center gap-3 py-2 px-3 rounded active-link">
                    <i class="fa fa-code"></i>
                    <span>Web jurusan</span>
                </a>
                <a href="#" class="flex items-center gap-3 py-2 px-3 rounded hover:bg-white/10">
                    <i class="fa fa-info-circle"></i>
                    <span>Informasi jurusan</span>
                </a>
                <a href="#" class="flex items-center gap-3 py-2 px-3 rounded hover:bg-white/10">
                    <i class="fa fa-user"></i>
                    <span>Profil</span>
                </a>
            </nav>

            <div class="mt-8 pt-4 border-t border-white/20">
                <button class="flex items-center gap-2 py-2 px-3 w-full rounded bg-white/20 hover:bg-white/30 transition">
                    <i class="fa fa-sign-out"></i>
                    <span>Logout</span>
                </button>
            </div>
        </div>

        <!-- === KONTEN UTAMA === -->
        <div class="flex-1 space-y-6">

            <!-- === DESKTOP 1: BERANDA === -->
            <div id="beranda" class="card p-6">
                <div class="flex flex-col md:flex-row gap-6 mb-6">
                    <div class="md:w-1/3">
                        <img src="https://via.placeholder.com/300x180?text=Gedung+Sekolah" alt="Gedung Sekolah" class="w-full h-auto rounded-lg object-cover">
                    </div>
                    <div class="md:w-2/3 flex flex-col justify-center">
                        <h2 class="text-2xl font-bold text-gray-800 mb-2">Layanan informasi digital siswa</h2>
                        <p class="text-gray-500 mb-4">SMKN 4 TASIKMALAYA</p>
                        <p class="text-gray-600 text-sm">Portal informasi lengkap untuk siswa, orang tua, dan masyarakat mengenai program keahlian, kegiatan sekolah, dan informasi akademik.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="card border p-4 text-center hover:border-blue-400 transition cursor-pointer">
                        <i class="fa fa-globe text-3xl text-blue-600 mb-2"></i>
                        <h4 class="font-semibold">Web Jurusan</h4>
                        <p class="text-xs text-gray-500">Akses website jurusan secara lengkap</p>
                    </div>
                    <div class="card border p-4 text-center hover:border-blue-400 transition cursor-pointer">
                        <i class="fa fa-info-circle text-3xl text-blue-600 mb-2"></i>
                        <h4 class="font-semibold">Informasi Jurusan</h4>
                        <p class="text-xs text-gray-500">Lihat informasi lengkap setiap jurusan</p>
                    </div>
                    <div class="card border p-4 text-center hover:border-blue-400 transition cursor-pointer">
                        <i class="fa fa-bullhorn text-3xl text-blue-600 mb-2"></i>
                        <h4 class="font-semibold">Pengumuman</h4>
                        <p class="text-xs text-gray-500">Tidak ada pengumuman terbaru</p>
                    </div>
                </div>

                <div class="text-right">
                    <a href="#" class="text-blue-600 text-sm hover:underline">Lihat semua →</a>
                </div>
            </div>

            <!-- === DESKTOP 2: DAFTAR JURUSAN === -->
            <div id="daftar-jurusan" class="card p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Akses Web Jurusan</h3>
                <p class="text-gray-500 mb-6">Klik jurusan yang ingin dikunjungi</p>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="card border p-5 text-center jurusan-card cursor-pointer" onclick="showJurusanInfo('RPL')">
                        <i class="fa fa-code text-3xl text-blue-600 mb-2"></i>
                        <h4 class="font-semibold">RPL</h4>
                    </div>
                    <div class="card border p-5 text-center jurusan-card cursor-pointer" onclick="showJurusanInfo('TKJ')">
                        <i class="fa fa-wifi text-3xl text-green-600 mb-2"></i>
                        <h4 class="font-semibold">TKJ</h4>
                    </div>
                    <div class="card border p-5 text-center jurusan-card cursor-pointer" onclick="showJurusanInfo('TBSM')">
                        <i class="fa fa-cog text-3xl text-orange-600 mb-2"></i>
                        <h4 class="font-semibold">TBSM</h4>
                    </div>
                    <div class="card border p-5 text-center jurusan-card cursor-pointer" onclick="showJurusanInfo('TOI')">
                        <i class="fa fa-industry text-3xl text-purple-600 mb-2"></i>
                        <h4 class="font-semibold">TOI</h4>
                    </div>
                    <div class="card border p-5 text-center jurusan-card cursor-pointer" onclick="showJurusanInfo('DKV')">
                        <i class="fa fa-paint-brush text-3xl text-pink-600 mb-2"></i>
                        <h4 class="font-semibold">DKV</h4>
                    </div>
                </div>
            </div>

            <!-- === DESKTOP 3: INFORMASI JURUSAN === -->
            <div id="info-jurusan" class="card p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Informasi Jurusan</h3>
                
                <div id="detail-jurusan">
                    <!-- Info RPL (Default) -->
                    <div id="info-RPL">
                        <div class="flex items-start gap-4 mb-4">
                            <div class="bg-blue-100 p-3 rounded-lg">
                                <i class="fa fa-code text-2xl text-blue-600"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800">RPL</h4>
                                <p class="text-sm text-gray-500">Rekayasa Perangkat Lunak</p>
                            </div>
                        </div>
                        
                        <div class="space-y-4 text-gray-600">
                            <div>
                                <h5 class="font-semibold text-gray-800 flex items-center gap-2">
                                    <i class="fa fa-book text-blue-500"></i> Tentang Jurusan
                                </h5>
                                <p class="mt-1 ml-6">RPL adalah jurusan yang fokus pada pengembangan perangkat lunak, pembuatan aplikasi, dan teknologi informasi.</p>
                                <p class="text-sm text-blue-600 ml-6 mt-1">bisa.dilihat/disini-yaitu pada pengembangan perangkat-lengkap-aplikasi-dan teknologi informasi.</p>
                            </div>
                            
                            <div>
                                <h5 class="font-semibold text-gray-800 flex items-center gap-2">
                                    <i class="fa fa-briefcase text-green-500"></i> Prospek Karir
                                </h5>
                                <p class="mt-1 ml-6">Programmer, Web Developer, IT Support, desainer, dan lainnya.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Info TKJ -->
                    <div id="info-TKJ" style="display:none;">
                        <div class="flex items-start gap-4 mb-4">
                            <div class="bg-green-100 p-3 rounded-lg">
                                <i class="fa fa-wifi text-2xl text-green-600"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800">TKJ</h4>
                                <p class="text-sm text-gray-500">Teknik Komputer dan Jaringan</p>
                            </div>
                        </div>
                        <p class="text-gray-600">Fokus pada instalasi, konfigurasi, dan perawatan jaringan komputer.</p>
                    </div>

                    <!-- Info TBSM -->
                    <div id="info-TBSM" style="display:none;">
                        <div class="flex items-start gap-4 mb-4">
                            <div class="bg-orange-100 p-3 rounded-lg">
                                <i class="fa fa-motorcycle text-2xl text-orange-600"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800">TBSM</h4>
                                <p class="text-sm text-gray-500">Teknik dan Bisnis Sepeda Motor</p>
                            </div>
                        </div>
                        <p class="text-gray-600">Mempelajari perawatan, perbaikan sepeda motor, dan aspek bisnisnya.</p>
                    </div>

                    <!-- Info TOI -->
                    <div id="info-TOI" style="display:none;">
                        <div class="flex items-start gap-4 mb-4">
                            <div class="bg-purple-100 p-3 rounded-lg">
                                <i class="fa fa-cogs text-2xl text-purple-600"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800">TOI</h4>
                                <p class="text-sm text-gray-500">Teknik Otomasi Industri</p>
                            </div>
                        </div>
                        <p class="text-gray-600">Mempelajari sistem otomatisasi dan kontrol di dunia industri.</p>
                    </div>

                    <!-- Info DKV -->
                    <div id="info-DKV" style="display:none;">
                        <div class="flex items-start gap-4 mb-4">
                            <div class="bg-pink-100 p-3 rounded-lg">
                                <i class="fa fa-paint-brush text-2xl text-pink-600"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800">DKV</h4>
                                <p class="text-sm text-gray-500">Desain Komunikasi Visual</p>
                            </div>
                        </div>
                        <p class="text-gray-600">Mempelajari desain grafis, multimedia, fotografi, dan komunikasi visual.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- JavaScript -->
    <script>
        function showJurusanInfo(kode) {
            // Sembunyikan semua info
            const allInfo = document.querySelectorAll('[id^="info-"]');
            allInfo.forEach(el => el.style.display = 'none');
            
            // Tampilkan yang dipilih
            const selected = document.getElementById('info-' + kode);
            if (selected) selected.style.display = 'block';
        }
    </script>
</body>
</html>
