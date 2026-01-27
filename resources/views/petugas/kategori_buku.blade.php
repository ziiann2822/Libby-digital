<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Goperpus | Kategori Buku</title>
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
        .book-card {
            cursor: default;
        }
        .book-card:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .search-wrapper {
            position: relative;
            max-width: 100%;
        }
        .search-icon {
            position: absolute;
            left: 12px;
            top: 12px;
            z-index: 10;
            pointer-events: none;
        }
        /* Custom scrollbar untuk ulasan */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen font-inter">

{{-- NAVBAR PETUGAS --}}
<nav class="bg-primary shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <!-- Logo, Brand, dan Menu Kiri -->
            <div class="flex items-center space-x-8">
                <!-- Logo dan Brand -->
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('assets/logo.png') }}" alt="Goperpus Logo" class="h-10 w-10 rounded-full object-cover shadow-md">
                    <span class="text-white font-bold text-xl">
                        Goperpus
                    </span>
                </div>

                <!-- Desktop Menu (Kiri) -->
                <div class="hidden lg:flex items-center space-x-6">
                    <a href="{{ route('petugas.home') }}" class="text-white hover:text-primary-light transition-all duration-200 font-medium hover:border-b-2 hover:border-white pb-1">
                        Home
                    </a>
                    
                    <a href="{{ route('petugas.kategori') }}" class="text-white hover:text-primary-light transition-all duration-200 font-medium border-b-2 border-white pb-1">
                        Kategori Buku
                    </a>

                    <a href="{{ route('petugas.riwayat') }}" class="text-white hover:text-primary-light transition-all duration-200 font-medium hover:border-b-2 hover:border-white pb-1">
                        Riwayat Peminjam
                    </a>
                </div>
            </div>

            <!-- Mobile menu button -->
            <button class="lg:hidden text-white hover:text-primary-light transition-colors duration-200" 
                    onclick="toggleMobileMenu()">
                <i class="fas fa-bars text-xl"></i>
            </button>

            <!-- User Menu (Kanan) -->
            <div class="hidden lg:flex items-center space-x-4">
                <a href="{{ route('petugas.profile.index') }}" class="text-white hover:text-primary-light transition-all duration-200 flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-primary-dark">
                    <i class="fas fa-user-circle text-xl"></i>
                    <span class="font-medium">Profil</span>
                </a>
                
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md">
                        <i class="fas fa-sign-out-alt mr-2"></i>Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden lg:hidden pb-4">
            <div class="flex flex-col space-y-2">
                <a href="{{ route('petugas.home') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200">
                    <i class="fas fa-home mr-2"></i>Home
                </a>
                <a href="{{ route('petugas.kategori') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200">
                    <i class="fas fa-book mr-2"></i>Kategori Buku
                </a>
                <a href="{{ route('petugas.riwayat') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200">
                    <i class="fas fa-history mr-2"></i>Riwayat Peminjam
                </a>
                <div class="border-t border-primary-dark pt-2 mt-2">
                    <a href="{{ route('petugas.profile.index') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200 block">
                        <i class="fas fa-user-circle mr-2"></i>Profil
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-sign-out-alt mr-2"></i>Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>

{{-- CONTENT --}}
<div class="container mx-auto px-4 py-8">
    <!-- Header Section -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="mb-4 md:mb-0">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Koleksi Buku Perpustakaan</h1>
                <p class="text-gray-600">Jelajahi berbagai pilihan buku berkualitas dari berbagai genre dan kategori</p>
            </div>
        </div>
        
        <!-- Search Bar -->
        <div class="search-wrapper max-w-md mt-4">
            <i class="fas fa-search search-icon text-gray-400"></i>
            <input type="text" id="searchInput" placeholder="Cari berdasarkan judul atau penulis..."
                class="w-full px-4 py-2.5 pl-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm"
                onkeyup="filterBooks()">
        </div>
    </div>

    {{-- CARD LIST --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="booksContainer">
        @forelse ($categories as $buku)
        <div class="book-item" data-title="{{ strtolower($buku->name) }}" data-author="{{ strtolower($buku->penulis) }}">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 book-card">

                {{-- FOTO --}}
                <div class="h-48 bg-gray-200 overflow-hidden">
                    @if ($buku->foto)
                        <img src="{{ asset('storage/'.$buku->foto) }}"
                             class="w-full h-full object-cover hover:scale-110 transition-transform duration-500">
                    @else
                        <div class="flex items-center justify-center h-full text-gray-500">
                            <div class="text-center">
                                <i class="fas fa-image text-4xl mb-2"></i>
                                <p>Tidak ada foto</p>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- BODY --}}
                <div class="p-5">
                    <h3 class="font-bold text-xl mb-2 text-gray-800">{{ $buku->name }}</h3>

                    <p class="text-sm text-gray-500 mb-3 flex items-center">
                        <i class="fas fa-user-edit mr-2"></i>
                        Penulis: {{ $buku->penulis }}
                    </p>

                    <p class="text-sm text-gray-600 mb-4 line-clamp-3">
                        {{ $buku->deskripsi ?? 'Tidak ada deskripsi' }}
                    </p>

                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center text-sm font-semibold">
                            <i class="fas fa-boxes mr-2 text-primary"></i>
                            <span>Stok: {{ $buku->stok }}</span>
                        </div>
                        <div class="flex items-center text-sm">
                            @if ($buku->stok > 0)
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">Tersedia</span>
                            @else
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium">Habis</span>
                            @endif
                        </div>
                    </div>

                    {{-- RATING --}}
                    <div class="flex items-center mb-4">
                        <div class="flex text-yellow-400">
                            @php
                                $avgRating = round($buku->avg_rating ?? 0);
                                $totalRating = $buku->total_rating ?? 0;
                            @endphp
                            {{ str_repeat('★', $avgRating) }}
                            {{ str_repeat('☆', 5 - $avgRating) }}
                        </div>
                        <span class="text-gray-500 text-sm ml-2">({{ $totalRating }} rating)</span>
                    </div>

                    {{-- AKSI --}}
                    <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                        {{-- TOMBOL PINJAM (DISABLED) --}}
                        <button disabled
                                class="px-4 py-2 rounded-lg bg-gray-300 text-gray-600 cursor-not-allowed text-sm flex items-center">
                            <i class="fas fa-book-reader mr-2"></i>
                            Pinjam
                        </button>

                        {{-- TOMBOL DETAIL --}}
                        <a href="{{ route('petugas.detail-buku', ['id' => $buku->id]) }}"
                           class="text-primary hover:bg-blue-50 px-3 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-info-circle"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
        @empty
        <div class="col-span-full flex flex-col items-center justify-center py-12">
            <i class="fas fa-book-open text-gray-300 text-6xl mb-4"></i>
            <p class="text-center text-gray-500 text-lg">
                Tidak ada buku yang tersedia saat ini
            </p>
            <p class="text-center text-gray-400 mt-2">
                Silakan cembali lagi nanti atau hubungi administrator
            </p>
        </div>
        @endforelse
    </div>

    <div id="noResults" class="bg-white rounded-xl shadow-lg p-12 text-center hidden">
        <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-700 mb-2">Tidak ada hasil pencarian</h3>
        <p class="text-gray-500 mb-6">Coba kata kunci lain atau hubungi administrator</p>
        <button onclick="document.getElementById('searchInput').value = ''; filterBooks();"
            class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md">
            <i class="fas fa-redo mr-2"></i> Reset Pencarian
        </button>
    </div>
</div>

{{-- SCRIPT --}}
<script>
// Mobile menu toggle
function toggleMobileMenu() {
    const menu = document.getElementById('mobileMenu');
    menu.classList.toggle('hidden');
}

// Fungsi untuk filter buku berdasarkan pencarian
function filterBooks() {
    const searchInput = document.getElementById('searchInput').value.toLowerCase();
    const bookItems = document.querySelectorAll('.book-item');
    const noResults = document.getElementById('noResults');
    
    let visibleCount = 0;
    
    bookItems.forEach(item => {
        const title = item.getAttribute('data-title');
        const author = item.getAttribute('data-author');
        
        if (title.includes(searchInput) || author.includes(searchInput)) {
            item.style.display = 'block';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });
    
    // Show/hide no results message
    if (visibleCount === 0 && searchInput.length > 0) {
        noResults.classList.remove('hidden');
    } else {
        noResults.classList.add('hidden');
    }
}
</script>

</body>
</html>