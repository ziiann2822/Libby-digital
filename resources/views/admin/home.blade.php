<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Goperpus | Admin</title>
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
        /* Welcome Section Styles */
        .welcome-bg {
            background-image: url('{{ asset("assets/book.png") }}');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        .welcome-bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(13, 110, 253, 0.7);
            border-radius: 0.75rem;
        }
        .welcome-content {
            position: relative;
            z-index: 10;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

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
                    <a href="#" class="text-white hover:text-primary-light transition-all duration-200 font-medium border-b-2 border-white pb-1">
                        Home
                    </a>
                    
                   <a href="{{ route('admin.kategori') }}"
   class="text-white hover:text-primary-light transition-all duration-200 font-medium hover:border-b-2 hover:border-white pb-1">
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
                                <i class="fas fa-users mr-2"></i>Data Peminjam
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

           
            <div class="hidden lg:flex items-center space-x-4">
                
                <a href="{{ route('admin.profile.show') }}" class="text-white hover:text-primary-light transition-all duration-200 flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-primary-dark">
                    <i class="fas fa-user-circle text-xl"></i>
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

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden lg:hidden pb-4">
            <div class="flex flex-col space-y-2">
                <a href="#" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200">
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
                    {{-- PERBAIKAN: Link Profil Mobile --}}
                    <a href="{{ route('admin.profile.show') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200 block">
                        <i class="fas fa-user-circle mr-2"></i>Profil
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg transition-colors duration-200">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>

{{-- CONTENT --}}
<div class="container mx-auto px-4 py-8">
    <!-- Welcome Section -->
    <div class="welcome-bg rounded-xl shadow-lg p-8 mb-8">
        <div class="welcome-content">
            <div class="text-center">
                <h1 class="text-4xl font-bold text-white mb-4">
                    Selamat Datang di <span class="text-yellow-300">Goperpus</span>
                </h1>
                <p class="text-xl text-blue-100 max-w-3xl mx-auto mb-6">
                    Sistem perpustakaan digital yang menyediakan akses mudah ke berbagai koleksi buku berkualitas untuk mendukung kebutuhan pembelajaran dan penelitian Anda.
                </p>
                <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-lg p-4 mb-6 max-w-2xl mx-auto border border-white border-opacity-30">
                    <p class="text-white">
                        <i class="fas fa-info-circle text-yellow-300 mr-2"></i>
                        <strong>Goperpus</strong> adalah aplikasi peminjaman buku digital yang memungkinkan Anda untuk meminjam buku secara online.
                    </p>
                </div>
                <div class="mt-6">
                    <button class="bg-yellow-400 hover:bg-yellow-300 text-gray-800 font-medium px-6 py-3 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md">
                        Jelajahi Koleksi
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Book Carousel Section with Additional Info -->
<div class="bg-gray-100 py-12">
    <div class="container mx-auto px-4">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Buku Rekomendasi</h2>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Book Carousel (2/3 width on large screens) -->
            <div class="lg:col-span-2">
                <div class="relative bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="overflow-hidden">
                        <div id="bookCarousel" class="flex transition-transform duration-500 ease-in-out">
                            <!-- Book 1 -->
                            <div class="min-w-full">
                                <div class="bg-white rounded-lg overflow-hidden">
                                    <img src="{{ asset('assets/l.png') }}" alt="Book Cover" class="w-full h-96 object-cover">
                                    <div class="p-6">
                                        <h3 class="font-bold text-xl text-gray-800 mb-2">Laskar Pelangi</h3>
                                        <p class="text-gray-600 mb-4">Andrea Hirata</p>
                                        <p class="text-sm text-gray-500 mb-4">Novel inspiratif tentang perjuangan 10 anak dari keluarga miskin di Belitung yang berjuang demi pendidikan dan mimpi mereka.</p>
                                        <div class="flex items-center justify-between">
                                            <span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-full text-sm font-medium">
                                                <i class="fas fa-fire mr-1"></i>Populer
                                            </span>
                                            <button class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                                                Lihat Kategori Buku
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Book 2 -->
                            <div class="min-w-full">
                                <div class="bg-white rounded-lg overflow-hidden">
                                    <img src="{{ asset('assets/f.png') }}" alt="Book Cover" class="w-full h-96 object-cover">
                                    <div class="p-6">
                                        <h3 class="font-bold text-xl text-gray-800 mb-2">Filosofi Teras</h3>
                                        <p class="text-gray-600 mb-4">Henry Manampiring</p>
                                        <p class="text-sm text-gray-500 mb-4">Mengajarkan filsafat Stoik untuk mengatasi masalah hidup modern dengan cara yang sederhana dan praktis.</p>
                                        <div class="flex items-center justify-between">
                                            <span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-full text-sm font-medium">
                                                <i class="fas fa-fire mr-1"></i>Populer
                                            </span>
                                            <button class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                                                Lihat Kategori Buku
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Book 3 -->
                            <div class="min-w-full">
                                <div class="bg-white rounded-lg overflow-hidden">
                                    <img src="{{ asset('assets/s.png') }}" alt="Book Cover" class="w-full h-96 object-cover">
                                    <div class="p-6">
                                        <h3 class="font-bold text-xl text-gray-800 mb-2">Sapiens</h3>
                                        <p class="text-gray-600 mb-4">Yuval Noah Harari</p>
                                        <p class="text-sm text-gray-500 mb-4">Sejarah singkat umat manusia dari zaman prasejarah hingga era modern, mengungkap bagaimana Homo sapiens mendominasi dunia.</p>
                                        <div class="flex items-center justify-between">
                                            <span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-full text-sm font-medium">
                                                <i class="fas fa-fire mr-1"></i>Populer
                                            </span>
                                            <button class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                                                Lihat Kategori Buku
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Carousel Controls -->
                    <button id="prevBtn" class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white rounded-full p-3 shadow-lg hover:bg-gray-100 transition-colors duration-200 z-10">
                        <i class="fas fa-chevron-left text-gray-700"></i>
                    </button>
                    <button id="nextBtn" class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white rounded-full p-3 shadow-lg hover:bg-gray-100 transition-colors duration-200 z-10">
                        <i class="fas fa-chevron-right text-gray-700"></i>
                    </button>
                </div>
                
                <!-- Carousel Indicators -->
                <div class="flex justify-center mt-6 space-x-2">
                    <button class="w-3 h-3 rounded-full bg-primary transition-colors duration-200" onclick="goToSlide(0)"></button>
                    <button class="w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400 transition-colors duration-200" onclick="goToSlide(1)"></button>
                    <button class="w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400 transition-colors duration-200" onclick="goToSlide(2)"></button>
                </div>
            </div>
            
            <!-- Additional Info Section (1/3 width on large screens) -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-info-circle text-primary mr-2"></i>
                        Cara Peminjaman
                    </h3>
                    <ol class="space-y-3">
                        <li class="flex items-start">
                            <span class="bg-primary text-white rounded-full w-6 h-6 flex items-center justify-center text-sm mr-3 flex-shrink-0">1</span>
                            <p class="text-gray-600">Pilih buku yang ingin dipinjam dari katalog online</p>
                        </li>
                        <li class="flex items-start">
                            <span class="bg-primary text-white rounded-full w-6 h-6 flex items-center justify-center text-sm mr-3 flex-shrink-0">2</span>
                            <p class="text-gray-600">Klik tombol "Pinjam" dan konfirmasi peminjaman</p>
                        </li>
                        <li class="flex items-start">
                            <span class="bg-primary text-white rounded-full w-6 h-6 flex items-center justify-center text-sm mr-3 flex-shrink-0">3</span>
                            <p class="text-gray-600">Setelah melakukan proses peminjaman silahkan ambil buku</p>
                        </li>
                        <li class="flex items-start">
                            <span class="bg-primary text-white rounded-full w-6 h-6 flex items-center justify-center text-sm mr-3 flex-shrink-0">4</span>
                            <p class="text-gray-600">Kembalikan buku sebelum tanggal jatuh tempo</p>
                        </li>
                    </ol>
                </div>
                
                <div class="bg-gradient-to-br from-primary to-primary-dark rounded-xl shadow-lg p-6 text-white">
                    <h3 class="text-xl font-bold mb-4 flex items-center">
                        <i class="fas fa-clock mr-2"></i>
                        Ketentuan Pengembalian
                    </h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-calendar-alt mt-1 mr-2 text-blue-200"></i>
                            <p class="text-blue-100">Maksimal peminjaman 7 hari untuk buku biasa</p>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-exclamation-triangle mt-1 mr-2 text-blue-200"></i>
                            <p class="text-blue-100">Denda keterlambatan Rp 2.000/hari</p>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-redo mt-1 mr-2 text-blue-200"></i>
                            <p class="text-blue-100">Perpanjangan maksimal 2 kali (jika tersedia)</p>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-book-medical mt-1 mr-2 text-blue-200"></i>
                            <p class="text-blue-100">Ganti rugi jika buku hilang atau rusak</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="container mx-auto px-4 py-12">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Mengapa Memilih Goperpus?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="text-center p-6 rounded-lg bg-blue-50 hover:bg-blue-100 transition-colors duration-200">
                <div class="bg-primary text-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-book-open text-2xl"></i>
                </div>
                <h3 class="font-bold text-lg text-gray-800 mb-2">Koleksi Lengkap</h3>
                <p class="text-gray-600">Akses ribuan buku fisik dari berbagai genre dan kategori yang dapat dipinjam secara online.</p>
            </div>
            
            <div class="text-center p-6 rounded-lg bg-green-50 hover:bg-green-100 transition-colors duration-200">
                <div class="bg-green-500 text-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-hand-holding-heart text-2xl"></i>
                </div>
                <h3 class="font-bold text-lg text-gray-800 mb-2">Peminjaman Praktis</h3>
                <p class="text-gray-600">Proses peminjaman buku yang cepat dan mudah tanpa perlu datang langsung ke perpustakaan.</p>
            </div>
            
            <div class="text-center p-6 rounded-lg bg-purple-50 hover:bg-purple-100 transition-colors duration-200">
                <div class="bg-purple-500 text-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-clock text-2xl"></i>
                </div>
                <h3 class="font-bold text-lg text-gray-800 mb-2">Pengingat Otomatis</h3>
                <p class="text-gray-600">Notifikasi pengingat untuk tanggal pengembalian buku agar terhindar dari denda keterlambatan.</p>
            </div>
        </div>
    </div>
</div>

<script>
    // Mobile menu toggle
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        menu.classList.toggle('hidden');
    }
    
    // Book carousel functionality
    const carousel = document.getElementById('bookCarousel');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const indicators = document.querySelectorAll('.flex.justify-center.mt-6 button');
    
    let currentSlide = 0;
    const totalSlides = 3;
    
    function updateCarousel() {
        carousel.style.transform = `translateX(-${currentSlide * 100}%)`;
        
        // Update indicators
        indicators.forEach((indicator, index) => {
            if (index === currentSlide) {
                indicator.classList.remove('bg-gray-300');
                indicator.classList.add('bg-primary');
            } else {
                indicator.classList.remove('bg-primary');
                indicator.classList.add('bg-gray-300');
            }
        });
    }
    
    function goToSlide(slideIndex) {
        currentSlide = slideIndex;
        updateCarousel();
    }
    
    function nextSlide() {
        currentSlide = (currentSlide + 1) % totalSlides;
        updateCarousel();
    }
    
    function prevSlide() {
        currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
        updateCarousel();
    }
    
    prevBtn.addEventListener('click', prevSlide);
    nextBtn.addEventListener('click', nextSlide);
    
    // Auto-play carousel
    setInterval(nextSlide, 5000);
</script>
</body>
</html>