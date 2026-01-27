<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Goperpus | Kategori Buku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0d6efd',
                        'primary-dark': '#0b5ed7',
                        'primary-light': '#3d8bfd'
                    }
                }
            }
        }
    </script>
    <style>
        /* Style khusus untuk search icon */
        .search-wrapper {
            position: relative;
        }
        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            pointer-events: none;
        }
        /* Animasi untuk ilustrasi */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen">

{{-- NAVBAR USER (SAMA DENGAN HOME) --}}
<nav class="bg-primary shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center space-x-8">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('assets/logo.png') }}" alt="Goperpus Logo" class="h-10 w-10 rounded-full object-cover shadow-md">
                    <span class="text-white font-bold text-xl">Goperpus</span>
                </div>
                <div class="hidden lg:flex items-center space-x-6">
                    <a href="{{ route('user.home') }}" class="text-white hover:text-primary-light transition-all duration-200 font-medium hover:border-b-2 hover:border-white pb-1">Home</a>
                    <a href="{{ route('user.kategori') }}" class="text-white hover:text-primary-light transition-all duration-200 font-medium border-b-2 border-white pb-1">Kategori Buku</a>
                    <a href="{{ route('user.riwayat') }}" class="text-white hover:text-primary-light transition-all duration-200 font-medium hover:border-b-2 hover:border-white pb-1">Pinjaman Saya</a>
                </div>
            </div>
            <button class="lg:hidden text-white hover:text-primary-light transition-colors duration-200" onclick="toggleMobileMenu()">
                <i class="fas fa-bars text-xl"></i>
            </button>
            <div class="hidden lg:flex items-center space-x-4">
                <a href="{{ route('user.profile.index') }}" class="text-white hover:text-primary-light transition-all duration-200 flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-primary-dark">
                    <i class="fas fa-user"></i>
                    <span class="font-medium">Profil</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </form>
            </div>
        </div>
        <div id="mobileMenu" class="hidden lg:hidden pb-4">
            <div class="flex flex-col space-y-2">
                <a href="{{ route('user.home') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200"><i class="fas fa-home mr-2"></i>Home</a>
                <a href="{{ route('user.kategori') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200"><i class="fas fa-book mr-2"></i>Kategori Buku</a>
                <a href="{{ route('user.riwayat') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200"><i class="fas fa-bookmark mr-2"></i>Pinjaman Saya</a>
                <div class="border-t border-primary-dark pt-2 mt-2">
                    <a href="{{ route('user.profile.index') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200 flex items-center space-x-2">
                        <i class="fas fa-user"></i>
                        <span class="font-medium">Profil</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="mt-2">@csrf <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg transition-colors duration-200"><i class="fas fa-sign-out-alt mr-2"></i>Logout</button></form>
                </div>
            </div>
        </div>
    </div>
</nav>

{{-- CONTENT KATEGORI BUKU --}}
<div class="container mx-auto px-4 py-8">
    <!-- Header Section -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="mb-4 md:mb-0">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Koleksi Buku</h1>
                <p class="text-gray-600">Jelajahi berbagai pilihan buku berkualitas dari berbagai genre dan kategori</p>
            </div>
        </div>
        
        <!-- SEARCH BAR YANG SUDAH DIPERBAIKI -->
        <div class="search-wrapper max-w-md mt-4">
            <i class="fas fa-search search-icon text-gray-400"></i>
            <input type="text" id="searchInput" placeholder="Cari berdasarkan judul atau penulis..."
                class="w-full px-4 py-2.5 pl-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all text-sm"
                onkeyup="filterBooks()">
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md shadow-sm">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    {{-- GRID BUKU (DENGAN DATA ATTRIBUTE UNTUK SEARCH) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="booksContainer">
        @forelse ($categories as $buku)
        <div class="book-item" data-title="{{ strtolower($buku->name) }}" data-author="{{ strtolower($buku->penulis) }}">
            <a href="{{ route('user.detail-buku', ['id' => $buku->id]) }}" class="group block bg-white rounded-xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden transform hover:-translate-y-2">
                <div class="h-64 bg-gray-200 overflow-hidden">
                    @if($buku->foto)
                        <img src="{{ asset('storage/'.$buku->foto) }}" alt="{{ $buku->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-100">
                            <i class="fas fa-book text-6xl"></i>
                        </div>
                    @endif
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-lg text-gray-800 truncate group-hover:text-primary transition-colors">{{ $buku->name }}</h3>
                    <p class="text-sm text-gray-500 mb-3 truncate">Oleh: {{ $buku->penulis }}</p>
                    <div class="flex items-center text-yellow-400 text-sm mb-3">
                        @php $avgRating = round($buku->avg_rating ?? 0); @endphp
                        @for($i=1;$i<=5;$i++)<i class="{{ $i <= $avgRating ? 'fas' : 'far' }} fa-star"></i>@endfor
                        <span class="text-gray-500 ml-2 text-xs">({{ $buku->total_rating ?? 0 }})</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <p class="text-sm text-gray-700">Stok: <span class="font-semibold text-primary">{{ $buku->stok }}</span></p>
                        <span class="text-xs bg-primary text-white px-2 py-1 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></span>
                    </div>
                </div>
            </a>
        </div>
        @empty
        <div class="col-span-full flex flex-col items-center justify-center py-12">
            <i class="fas fa-book-open text-gray-300 text-6xl mb-4"></i>
            <p class="text-center text-gray-500 text-lg">Tidak ada buku yang tersedia saat ini</p>
        </div>
        @endforelse
    </div>

    <!-- PESAN "TIDAK ADA HASIL" UNTUK LIVE SEARCH -->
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

{{-- === BAGIAN KOLEKSI PRIBADI YANG SUDAH DIPERCANTIK === --}}
<section class="bg-gradient-to-br from-blue-50 to-indigo-100 mt-20 py-16">
    <div class="container mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="flex flex-col md:flex-row items-center">
                <!-- Kolom Kiri: Teks -->
                <div class="md:w-1/2 p-8 lg:p-12">
                    <div class="mb-4">
                        <span class="bg-primary/10 text-primary text-sm font-semibold px-3 py-1 rounded-full">Fitur Unggulan</span>
                    </div>
                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-800 mb-4">Kelola Buku Favoritmu</h2>
                    <p class="text-gray-600 text-lg leading-relaxed mb-8">
                        Jangan pernah kehilangan jejak buku yang kamu sukai. Simpan buku-buku yang pernah kamu pinjam ke dalam koleksi pribadi dan akses kapan saja dengan mudah.
                    </p>
                    <a href="{{ route('user.koleksi-pribadi') }}" class="group inline-flex items-center bg-primary text-white font-bold py-3 px-8 rounded-full transition-all duration-300 transform hover:scale-105 hover:bg-primary-dark shadow-lg hover:shadow-2xl">
                        <i class="fas fa-book-open mr-2"></i> Lihat Koleksi Saya
                        <i class="fas fa-arrow-right ml-2 transition-transform duration-300 group-hover:translate-x-1"></i>
                    </a>
                </div>
                <!-- Kolom Kanan: Ilustrasi/Ikon -->
                <div class="md:w-1/2 bg-gradient-to-br from-primary to-primary-dark p-8 lg:p-12 flex items-center justify-center relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-white opacity-10 rounded-full -mr-20 -mt-20"></div>
                    <div class="absolute bottom-0 left-0 w-32 h-32 bg-white opacity-10 rounded-full -ml-16 -mb-16"></div>
                    <div class="text-center text-white float-animation">
                        <i class="fas fa-bookmark text-8xl mb-4"></i>
                        <p class="text-xl font-semibold">Koleksi Pribadi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- SCRIPT UNTUK MOBILE MENU DAN LIVE SEARCH --}}
<script>
function toggleMobileMenu() {
    const menu = document.getElementById('mobileMenu');
    menu.classList.toggle('hidden');
}

// FUNGSI LIVE SEARCH YANG DITAMBAHKAN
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
    
    // Tampilkan/sembunyikan pesan "tidak ada hasil"
    if (visibleCount === 0 && searchInput.length > 0) {
        noResults.classList.remove('hidden');
    } else {
        noResults.classList.add('hidden');
    }
}
</script>

</body>
</html>