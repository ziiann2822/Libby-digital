<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Goperpus | Koleksi Pribadi Saya</title>
    
    <!-- Tailwind CSS -->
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
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'fade-in-up': 'fadeInUp 0.6s ease-out',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>
<body class="bg-gray-50">

{{-- CONTENT KOLEKSI PRIBADI --}}
<div class="container mx-auto px-4 pt-12 pb-8 animate-fade-in">
    <!-- Header Section dengan Tombol Kembali -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-8 flex flex-col md:flex-row justify-between items-center">
        <div class="mb-4 md:mb-0">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Koleksi Pribadi Saya</h1>
            <p class="text-gray-600">Buku-buku yang pernah Anda pinjam dan statusnya "Dipinjam".</p>
        </div>
        <!-- === TOMBOL KEMBALI === -->
        <a href="{{ route('user.kategori') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-6 rounded-full transition-all duration-300 transform hover:scale-105 shadow-md flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Katalog
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md shadow-sm animate-fade-in-up" role="alert">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif
    
    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md shadow-sm animate-fade-in-up" role="alert">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <p>{{ session('error') }}</p>
            </div>
        </div>
    @endif

    {{-- GRID BUKU --}}
    @if($koleksi->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($koleksi as $buku)
            <div class="group bg-white rounded-xl shadow-md hover:shadow-2xl transition-all duration-500 overflow-hidden transform hover:-translate-y-3 animate-fade-in-up">
                <div class="relative h-64 bg-gray-200 overflow-hidden">
                    @if($buku->foto)
                        <img src="{{ asset('storage/' . $buku->foto) }}" alt="{{ $buku->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-100">
                            <i class="fas fa-book-open text-6xl"></i>
                        </div>
                    @endif
                    <!-- Overlay pada hover -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                        <span class="text-white font-semibold text-lg">{{ $buku->name }}</span>
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-lg text-gray-800 truncate mb-1" title="{{ $buku->name }}">{{ $buku->name }}</h3>
                    <p class="text-sm text-gray-500 mb-2 truncate">Oleh: {{ $buku->penulis }}</p>
                    <p class="text-xs text-gray-400 mb-4"><i class="fas fa-calendar-alt mr-1"></i> Terakhir Dipinjam: {{ \Carbon\Carbon::parse($buku->tanggal_pinjam_terakhir)->format('d M Y') }}</p>
                    <a href="{{ route('user.detail-buku', ['id' => $buku->id]) }}" class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-4 rounded-lg transition-all duration-300 flex items-center justify-center group-hover:bg-primary-dark">
                        <i class="fas fa-eye mr-2"></i> Lihat Detail
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <!-- EMPTY STATE YANG DIPERCANTIK -->
        <div class="bg-white rounded-xl shadow-lg p-12 text-center animate-fade-in-up">
            <i class="fas fa-bookmark text-8xl text-gray-300 mb-6"></i>
            <h3 class="text-2xl font-bold text-gray-700 mb-3">Koleksi Pribadi Masih Kosong</h3>
            <p class="text-gray-500 mb-8 max-w-md mx-auto">Sepertinya Anda belum pernah meminjam buku yang statusnya "Dipinjam". Ayo, jelajahi katalog buku kami dan temukan bacaan favorit Anda!</p>
            <a href="{{ route('user.kategori') }}" class="bg-primary hover:bg-primary-dark text-white font-bold py-3 px-8 rounded-full transition-all duration-300 transform hover:scale-105 shadow-lg">
                <i class="fas fa-compass mr-2"></i> Jelajahi Katalog Buku
            </a>
        </div>
    @endif
</div>

{{-- SCRIPT (MOBILE MENU DIHAPUS KARENA TIDAK ADA NAVBAR) --}}
{{-- Tidak ada script yang diperlukan lagi untuk halaman ini --}}

</body>
</html>