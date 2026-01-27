<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku | Goperpus Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0d6efd',
                        'primary-dark': '#0b5ed7',
                        'primary-light': '#3d8bfd'
                    },
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .logout-btn {
            background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);
            position: relative;
            overflow: hidden;
        }
        .logout-btn::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
        }
        .logout-btn:hover::before {
            left: 100%;
        }
        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(244, 67, 54, 0.3);
        }
        .logout-btn:active {
            transform: translateY(0);
            box-shadow: 0 5px 10px rgba(244, 67, 54, 0.3);
        }
        .logout-icon {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        .detail-image {
            max-height: 600px;
            object-fit: contain;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1rem;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen font-inter">

{{-- NAVBAR ADMIN --}}
<nav class="bg-primary shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <!-- Logo, Brand, dan Menu Kiri -->
            <div class="flex items-center space-x-8">
                <!-- Logo dan Brand -->
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('assets/logo.png') }}" alt="Goperpus Logo" class="h-10 w-10 rounded-full object-cover shadow-md">
                    <span class="text-white font-bold text-xl">Goperpus</span>
                </div>

                <!-- Desktop Menu (Kiri) -->
                <div class="hidden lg:flex items-center space-x-6">
                    <a href="{{ route('admin.home') }}" class="text-white hover:text-primary-light transition-all duration-200 font-medium hover:border-b-2 hover:border-white pb-1">
                        Home
                    </a>
                    
                    <a href="{{ route('admin.kategori') }}"
                        class="text-white hover:text-primary-light transition-all duration-200 font-medium border-b-2 border-white pb-1">
                        Kategori Buku
                    </a>

                    <!-- Dropdown Menu -->
                    <div class="relative group">
                        <button class="text-white hover:text-primary-light transition-all duration-200 font-medium hover:border-b-2 hover:border-white pb-1 flex items-center space-x-1">
                            <span>Data</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div class="absolute top-full left-0 mt-2 w-48 bg-white rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform group-hover:translate-y-0 translate-y-2">
                            <a href="{{ route('admin.petugas') }}" class="block px-4 py-3 text-gray-700 hover:bg-primary hover:text-white transition-colors duration-200 rounded-t-lg">
                                <i class="fas fa-user-tie mr-2"></i>Data Petugas
                            </a>
                            <a href="{{ route('admin.user') }}" class="block px-4 py-3 text-gray-700 hover:bg-primary hover:text-white transition-colors duration-200 rounded-b-lg">
                                <i class="fas fa-users mr-2"></i>Data user
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile menu button -->
            <button class="lg:hidden text-white hover:text-primary-light transition-colors duration-200" 
                    onclick="toggleMobileMenu()">
                <i class="fas fa-bars text-xl"></i>
            </button>

            <!-- User Menu (Kanan) -->
            <div class="hidden lg:flex items-center space-x-4">
                <a href="#" class="text-white hover:text-primary-light transition-all duration-200 flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-primary-dark">
                    <i class="fas fa-user-circle text-xl"></i>
                    <span class="font-medium">Profil</span>
                </a>
                
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="logout-btn text-white px-5 py-2.5 rounded-lg transition-all duration-300 flex items-center shadow-lg">
                        <i class="fas fa-sign-out-alt mr-2 logout-icon"></i>
                        <span class="font-medium">Logout</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden lg:hidden pb-4">
            <div class="flex flex-col space-y-2">
                <a href="{{ route('admin.home') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200">
                    <i class="fas fa-home mr-2"></i>Home
                </a>
                <a href="{{ route('admin.kategori') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200">
                    <i class="fas fa-book mr-2"></i>Kategori Buku
                </a>
                <div class="border-t border-primary-dark pt-2 mt-2">
                    <a href="{{ route('admin.petugas') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200 block">
                        <i class="fas fa-user-tie mr-2"></i>Data Petugas
                    </a>
                    <a href="{{ route('admin.user') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200 block">
                        <i class="fas fa-users mr-2"></i>Data user
                    </a>
                </div>
                <div class="border-t border-primary-dark pt-2 mt-2">
                    <a href="#" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200 block">
                        <i class="fas fa-user-circle mr-2"></i>Profil
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit" class="w-full logout-btn text-white px-3 py-2 rounded-lg transition-all duration-300 flex items-center justify-center shadow-lg">
                            <i class="fas fa-sign-out-alt mr-2 logout-icon"></i>
                            <span class="font-medium">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>

{{-- CONTENT --}}
<div class="container mx-auto px-4 py-8">
    <!-- Tombol Kembali -->
    <a href="{{ route('admin.kategori') }}" class="inline-flex items-center text-gray-600 hover:text-primary mb-6 transition-colors duration-200">
        <i class="fas fa-arrow-left mr-2"></i>
        <span>Kembali ke Daftar Kategori</span>
    </a>

    <!-- Main Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="flex flex-col lg:flex-row">
            <!-- Gambar Buku (Kiri) -->
            <div class="lg:w-1/3 bg-gray-100 p-8 flex items-center justify-center">
                @if ($buku->foto)
                    <img src="{{ asset('storage/' . $buku->foto) }}" alt="{{ $buku->name }}" class="w-full h-auto rounded-lg shadow-lg detail-image">
                @else
                    <div class="text-center">
                        <i class="fas fa-image text-8xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Tidak ada foto</p>
                    </div>
                @endif
            </div>

            <!-- Detail Buku (Kanan) -->
            <div class="lg:w-2/3 p-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $buku->name }}</h1>
                
                <div class="space-y-3 mb-6">
                    <p class="text-gray-600 flex items-center">
                        <i class="fas fa-user-edit w-5 text-primary mr-3"></i>
                        <span class="font-medium">Penulis:</span>
                        <span class="ml-2">{{ $buku->penulis }}</span>
                    </p>
                    <p class="text-gray-600 flex items-center">
                        <i class="fas fa-boxes w-5 text-primary mr-3"></i>
                        <span class="font-medium">Stok:</span>
                        <span class="ml-2 font-semibold">{{ $buku->stok }}</span>
                        @if ($buku->stok > 0)
                            <span class="ml-3 bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">Tersedia</span>
                        @else
                            <span class="ml-3 bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-medium">Habis</span>
                        @endif
                    </p>
                </div>

                <!-- Informasi Tambahan Buku -->
                <div class="mb-6">
                    <h3 class="font-semibold text-gray-700 mb-3">Informasi Buku</h3>
                    <div class="info-grid bg-gray-50 rounded-lg p-4">
                        <p class="text-gray-600 flex items-center">
                            <i class="fas fa-building w-5 text-primary mr-3"></i>
                            <span class="font-medium">Penerbit:</span>
                            <span class="ml-2">Gramedia Pustaka Utama</span>
                        </p>
                        <p class="text-gray-600 flex items-center">
                            <i class="fas fa-calendar w-5 text-primary mr-3"></i>
                            <span class="font-medium">Tahun Terbit:</span>
                            <span class="ml-2">2022</span>
                        </p>
                        <p class="text-gray-600 flex items-center">
                            <i class="fas fa-barcode w-5 text-primary mr-3"></i>
                            <span class="font-medium">ISBN:</span>
                            <span class="ml-2">978-602-03-0186-9</span>
                        </p>
                        <p class="text-gray-600 flex items-center">
                            <i class="fas fa-file-alt w-5 text-primary mr-3"></i>
                            <span class="font-medium">Jumlah Halaman:</span>
                            <span class="ml-2">320 halaman</span>
                        </p>
                        <p class="text-gray-600 flex items-center">
                            <i class="fas fa-ruler-combined w-5 text-primary mr-3"></i>
                            <span class="font-medium">Ukuran Buku:</span>
                            <span class="ml-2">14 cm x 21 cm</span>
                        </p>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="font-semibold text-gray-700 mb-2">Deskripsi</h3>
                    <p class="text-gray-600 leading-relaxed">
                        {{ $buku->deskripsi ?? 'Tidak ada deskripsi untuk buku ini.' }}
                    </p>
                </div>

                <!-- Rating Rata-Rata -->
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="font-semibold text-gray-700 mb-2">Rating Keseluruhan</h3>
                    <div class="flex items-center">
                        @php
                            $avgRating = round($avgRating ?? 0, 1);
                        @endphp
                        <div class="flex text-yellow-400 mr-3">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= floor($avgRating))
                                    <i class="fas fa-star"></i>
                                @elseif ($i - 0.5 <= $avgRating)
                                    <i class="fas fa-star-half-alt"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                        <span class="text-2xl font-bold text-gray-800">{{ $avgRating }}</span>
                        <span class="text-gray-500 ml-2">({{ $totalRating ?? 0 }} rating)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Ulasan -->
    <div class="mt-10">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Ulasan dan Rating Pengguna</h2>

        @if($ulasan->count() > 0)
            <div class="space-y-4">
                @foreach($ulasan as $item)
                    <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow duration-300">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h4 class="font-semibold text-lg text-gray-800">{{ $item->name }}</h4>
                                <div class="flex items-center mt-1">
                                    @php
                                        $userRating = $item->user_review_rating ?? 0;
                                    @endphp
                                    <div class="flex text-yellow-400 text-sm mr-2">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $userRating)
                                                <i class="fas fa-star"></i>
                                            @else
                                                <i class="far fa-star"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <span class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($item->created_at)->locale('id')->translatedFormat('d F Y') }}</span>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600 leading-relaxed">
                            {{ $item->isi_ulasan }}
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <i class="fas fa-comments text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Ulasan</h3>
                <p class="text-gray-500">Buku ini belum mendapatkan ulasan dari pengguna.</p>
            </div>
        @endif
    </div>
</div>

{{-- SCRIPT --}}
<script>
// Mobile menu toggle
function toggleMobileMenu() {
    const menu = document.getElementById('mobileMenu');
    menu.classList.toggle('hidden');
}
</script>

</body>
</html>