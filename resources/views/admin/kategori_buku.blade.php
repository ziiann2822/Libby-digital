<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Buku | Goperpus Admin</title>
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
        .modal-backdrop {
            backdrop-filter: blur(4px);
        }
        .modal-content {
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal-content::-webkit-scrollbar {
            width: 6px;
        }
        .modal-content::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        .modal-content::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }
        .modal-content::-webkit-scrollbar-thumb:hover {
            background: #555;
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
        .book-card {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .book-card:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .book-card:hover .book-image {
            transform: scale(1.05);
        }
        .book-image {
            transition: transform 0.5s ease;
        }
        .detail-image {
            max-height: 500px;
            object-fit: contain;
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
        /* Sembunyikan modal detail */
        #detailModal {
            display: none !important;
        }
        /* Info grid styling */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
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
                    <span class="text-white font-bold text-xl">
                        Goperpus
                    </span>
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
                <a href="{{ route('admin.profile.show') }}" class="text-white hover:text-primary-light transition-all duration-200 flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-primary-dark">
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
                    <a href="{{ route('admin.profile.show') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200 block">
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
    <!-- Header Section -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
        <div class="flex flex-col md:flex-row justify-between items-center mb-4">
            <div class="mb-4 md:mb-0">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Koleksi Kategori Buku</h1>
                <p class="text-gray-600">Kelola kategori buku yang tersedia di perpustakaan</p>
            </div>
            <button onclick="openAddModal()"
                class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md flex items-center">
                <i class="fas fa-plus mr-2"></i> Tambah Kategori
            </button>
        </div>
        
        <!-- Search Bar -->
        <div class="search-wrapper max-w-md">
            <i class="fas fa-search search-icon text-gray-400"></i>
            <input type="text" id="searchInput" placeholder="Cari berdasarkan judul atau penulis..."
                class="w-full px-4 py-2.5 pl-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm"
                onkeyup="filterBooks()">
        </div>
    </div>

    {{-- CARD LIST --}}
    <div id="booksContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($categories as $item)
        <div class="book-item" data-title="{{ strtolower($item->name) }}" data-author="{{ strtolower($item->penulis) }}">
            <a href="{{ route('admin.kategori.detail', $item->id) }}" class="block">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 book-card">
                    {{-- FOTO --}}
                    <div class="h-48 bg-gray-200 overflow-hidden">
                        @if ($item->foto)
                            <img src="{{ asset('storage/'.$item->foto) }}"
                                 class="w-full h-full object-cover book-image">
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
                        <h3 class="font-bold text-xl mb-2 text-gray-800">{{ $item->name }}</h3>

                        <p class="text-sm text-gray-500 mb-3 flex items-center">
                            <i class="fas fa-user-edit mr-2"></i>
                            Penulis: {{ $item->penulis }}
                        </p>

                        <p class="text-sm text-gray-600 mb-4 line-clamp-3">
                            {{ $item->deskripsi ?? 'Tidak ada deskripsi' }}
                        </p>

                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center text-sm font-semibold">
                                <i class="fas fa-boxes mr-2 text-primary"></i>
                                <span>Stok: {{ $item->stok }}</span>
                            </div>
                            <div class="flex items-center text-sm">
                                @if ($item->stok > 0)
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">Tersedia</span>
                                @else
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-medium">Habis</span>
                                @endif
                            </div>
                        </div>

                        {{-- TAMBAHKAN RATING DI SINI --}}
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center text-sm">
                                <div class="flex text-yellow-400 mr-2">
                                    @if($item->total_rating > 0)
                                        {{ str_repeat('★', round($item->avg_rating ?? 0)) }}
                                        {{ str_repeat('☆', 5 - round($item->avg_rating ?? 0)) }}
                                        <span class="text-gray-500 text-xs ml-2">({{ $item->total_rating }})</span>
                                    @else
                                        <span class="text-gray-400 text-xs">Belum ada rating</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- AKSI --}}
                        <div class="flex justify-between items-center pt-3 border-t border-gray-100">

                            {{-- TOMBOL PINJAM (KHUSUS USER - PAJANGAN) --}}
                            <button
                                disabled
                                class="px-4 py-2 rounded-lg bg-gray-300 text-gray-600
                                       cursor-not-allowed text-sm flex items-center">
                                <i class="fas fa-book-reader mr-2"></i>
                                Pinjam
                            </button>

                            {{-- AKSI ADMIN --}}
                            <div class="flex gap-2" onclick="event.stopPropagation()">
                                <button onclick="openEditModal(
                                    {{ $item->id }},
                                    '{{ $item->name }}',
                                    '{{ $item->penulis }}',
                                    '{{ $item->deskripsi }}',
                                    '{{ $item->stok }}'
                                )"
                                    class="text-primary hover:bg-blue-50 p-2 rounded-lg transition-colors duration-200">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <form action="{{ route('admin.kategori.destroy', $item->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')"
                                        class="text-red-500 hover:bg-red-50 p-2 rounded-lg transition-colors duration-200">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>

    <div id="noResults" class="bg-white rounded-xl shadow-lg p-12 text-center hidden">
        <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-700 mb-2">Tidak ada hasil pencarian</h3>
        <p class="text-gray-500 mb-6">Coba kata kunci lain atau tambahkan kategori buku baru</p>
        <button onclick="document.getElementById('searchInput').value = ''; filterBooks();"
            class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md">
            <i class="fas fa-redo mr-2"></i> Reset Pencarian
        </button>
    </div>

    @if ($categories->isEmpty())
    <div class="bg-white rounded-xl shadow-lg p-12 text-center">
        <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum ada kategori buku</h3>
        <p class="text-gray-500 mb-6">Tambahkan kategori buku pertama untuk memulai</p>
        <button onclick="openAddModal()"
            class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md">
            <i class="fas fa-plus mr-2"></i> Tambah Kategori Pertama
        </button>
    </div>
    @endif
</div>

{{-- MODAL TAMBAH --}}
<div id="addModal" class="fixed inset-0 modal-backdrop bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-2xl mx-4 rounded-2xl shadow-2xl modal-content">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-primary to-primary-dark px-6 py-4 rounded-t-2xl">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="bg-white/20 p-2 rounded-lg">
                        <i class="fas fa-plus text-white text-lg"></i>
                    </div>
                    <h2 class="text-xl font-semibold text-white">Tambah Kategori Buku Baru</h2>
                </div>
                <button onclick="closeAddModal()" class="text-white/80 hover:text-white transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Modal Body -->
        <div class="p-6">
            <form action="{{ route('admin.kategori.store') }}"
                  method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-tag mr-1 text-primary"></i> Nama Kategori
                        </label>
                        <input name="name" placeholder="Contoh: Novel, Komik, Buku Pelajaran" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm" 
                               required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user-pen mr-1 text-primary"></i> Penulis
                        </label>
                        <input name="penulis" placeholder="Contoh: Andrea Hirata" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm" 
                               required>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-align-left mr-1 text-primary"></i> Deskripsi
                    </label>
                    <textarea name="deskripsi" placeholder="Deskripsikan kategori buku ini..."
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm resize-none" 
                              rows="3"></textarea>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-boxes mr-1 text-primary"></i> Stok Buku
                        </label>
                        <input type="number" name="stok" placeholder="0" min="0"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm" 
                               required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-image mr-1 text-primary"></i> Foto Buku
                        </label>
                        <input type="file" name="foto" accept="image/*"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                    </div>
                </div>

                <!-- Informasi Tambahan Buku -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-700 mb-3 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-primary"></i>
                        Informasi Tambahan Buku
                    </h3>
                    <div class="info-grid">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-building mr-1 text-primary"></i> Penerbit
                            </label>
                            <input type="text" placeholder="Contoh: Gramedia" 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-calendar mr-1 text-primary"></i> Tahun Terbit
                            </label>
                            <input type="text" placeholder="Contoh: 2023" 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-barcode mr-1 text-primary"></i> ISBN
                            </label>
                            <input type="text" placeholder="Contoh: 978-602-03-0186-9" 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-file-alt mr-1 text-primary"></i> Jumlah Halaman
                            </label>
                            <input type="text" placeholder="Contoh: 320" 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-ruler-combined mr-1 text-primary"></i> Ukuran Buku
                            </label>
                            <input type="text" placeholder="Contoh: 14 cm x 21 cm" 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm">
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex justify-end gap-3 pt-5 border-t border-gray-100">
                    <button type="button" onclick="closeAddModal()"
                            class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-200 font-medium text-sm">
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                    <button type="submit" 
                            class="px-6 py-2.5 bg-gradient-to-r from-primary to-primary-dark hover:from-primary-dark hover:to-primary text-white rounded-lg transition-all duration-200 font-medium text-sm shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fas fa-save mr-2"></i>Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL EDIT --}}
<div id="editModal" class="fixed inset-0 modal-backdrop bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-2xl mx-4 rounded-2xl shadow-2xl modal-content">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-primary to-primary-dark px-6 py-4 rounded-t-2xl">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="bg-white/20 p-2 rounded-lg">
                        <i class="fas fa-edit text-white text-lg"></i>
                    </div>
                    <h2 class="text-xl font-semibold text-white">Edit Kategori Buku</h2>
                </div>
                <button onclick="closeEditModal()" class="text-white/80 hover:text-white transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Modal Body -->
        <div class="p-6">
            <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-tag mr-1 text-primary"></i> Nama Kategori
                        </label>
                        <input id="editName" name="name" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm" 
                               required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user-pen mr-1 text-primary"></i> Penulis
                        </label>
                        <input id="editPenulis" name="penulis" 
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm" 
                               required>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-align-left mr-1 text-primary"></i> Deskripsi
                    </label>
                    <textarea id="editDeskripsi" name="deskripsi"
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm resize-none" 
                              rows="3"></textarea>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-boxes mr-1 text-primary"></i> Stok Buku
                        </label>
                        <input id="editStok" type="number" name="stok" min="0"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm" 
                               required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-image mr-1 text-primary"></i> Foto Buku
                        </label>
                        <input type="file" name="foto" accept="image/*"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
                        <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah foto</p>
                    </div>
                </div>

                <!-- Informasi Tambahan Buku -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-700 mb-3 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-primary"></i>
                        Informasi Tambahan Buku
                    </h3>
                    <div class="info-grid">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-building mr-1 text-primary"></i> Penerbit
                            </label>
                            <input type="text" placeholder="Contoh: Gramedia" 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-calendar mr-1 text-primary"></i> Tahun Terbit
                            </label>
                            <input type="text" placeholder="Contoh: 2023" 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-barcode mr-1 text-primary"></i> ISBN
                            </label>
                            <input type="text" placeholder="Contoh: 978-602-03-0186-9" 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-file-alt mr-1 text-primary"></i> Jumlah Halaman
                            </label>
                            <input type="text" placeholder="Contoh: 320" 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-ruler-combined mr-1 text-primary"></i> Ukuran Buku
                            </label>
                            <input type="text" placeholder="Contoh: 14 cm x 21 cm" 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm">
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex justify-end gap-3 pt-5 border-t border-gray-100">
                    <button type="button" onclick="closeEditModal()"
                            class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all duration-200 font-medium text-sm">
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                    <button type="submit" 
                            class="px-6 py-2.5 bg-gradient-to-r from-primary to-primary-dark hover:from-primary-dark hover:to-primary text-white rounded-lg transition-all duration-200 font-medium text-sm shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <i class="fas fa-save mr-2"></i>Update Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- SCRIPT --}}
<script>
// Variabel global untuk menyimpan data detail
let detailId, detailName, detailAuthor, detailDescription, detailStock, detailImage;

function openAddModal() {
    addModal.classList.remove('hidden')
    addModal.classList.add('flex')
    document.body.style.overflow = 'hidden'
}
function closeAddModal() {
    addModal.classList.add('hidden')
    document.body.style.overflow = 'auto'
}

function openEditModal(id, name, penulis, deskripsi, stok) {
    editForm.action = `/admin/kategori-buku/${id}`
    editName.value = name
    editPenulis.value = penulis
    editDeskripsi.value = deskripsi
    editStok.value = stok

    editModal.classList.remove('hidden')
    editModal.classList.add('flex')
    document.body.style.overflow = 'hidden'
}
function closeEditModal() {
    editModal.classList.add('hidden')
    document.body.style.overflow = 'auto'
}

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

// Close modal when clicking outside
document.getElementById('addModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAddModal()
    }
})

document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditModal()
    }
})
</script>

</body>
</html>