<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Buku | {{ $buku->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { primary: '#0d6efd' } } } }
    </script>
    <style>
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
        
        /* Animasi untuk tombol */
        .btn-animation {
            transition: all 0.3s ease;
        }
        .btn-animation:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-100 to-blue-50 min-h-screen">
    {{-- NAVBAR PETUGAS --}}
    <nav class="bg-primary p-4 text-white flex justify-between shadow-lg">
        <a href="{{ route('petugas.kategori') }}" class="hover:underline flex items-center btn-animation">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Koleksi
        </a>
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                <i class="fas fa-user text-primary"></i>
            </div>
            <span>{{ auth()->user()->name }}</span>
        </div>
    </nav>

    <div class="container mx-auto p-6">
        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- KOLOM KIRI: DETAIL BUKU --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-6 rounded-lg shadow-xl hover:shadow-2xl transition-shadow duration-300">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="relative overflow-hidden rounded-lg">
                            @if($buku->foto)
                                <img src="{{ asset('storage/'.$buku->foto) }}" class="w-full h-80 object-cover rounded-lg transform hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-80 bg-gradient-to-br from-gray-200 to-gray-300 rounded-lg flex items-center justify-center text-gray-400">
                                    <i class="fas fa-book text-6xl"></i>
                                </div>
                            @endif
                            <div class="absolute top-0 right-0 bg-primary text-white px-3 py-1 rounded-bl-lg">
                                <span class="text-sm font-semibold">Stok: {{ $buku->stok }}</span>
                            </div>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold mb-2 text-gray-800">{{ $buku->name }}</h1>
                            <p class="text-lg text-gray-600 mb-4 flex items-center">
                                <i class="fas fa-user-edit mr-2 text-primary"></i>Oleh: {{ $buku->penulis }}
                            </p>
                            <p class="text-gray-700 mb-4">{{ $buku->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                            
                            <div class="flex items-center mb-4">
                                <div class="flex text-yellow-400">
                                    {{ str_repeat('★', round($avgRating ?? 0)) }}
                                    {{ str_repeat('☆', 5 - round($avgRating ?? 0)) }}
                                </div>
                                <span class="text-gray-500 text-sm ml-2">({{ $totalRating ?? 0 }} rating)</span>
                            </div>
                            
                            <div class="flex space-x-2">
                                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">Buku</span>
                                @if($buku->stok > 0)
                                    <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded">Tersedia</span>
                                @else
                                    <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded">Tidak Tersedia</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: INFORMASI TAMBAHAN --}}
            <div class="space-y-6">
                <div class="bg-white p-6 rounded-lg shadow-xl">
                    <h2 class="text-xl font-bold mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-primary"></i>Informasi Buku
                    </h2>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center pb-2 border-b">
                            <span class="text-gray-600">Stok Tersedia</span>
                            <span class="font-semibold text-primary">{{ $buku->stok }}</span>
                        </div>
                        <div class="flex justify-between items-center pb-2 border-b">
                            <span class="text-gray-600">Rating Rata-rata</span>
                            <div class="flex items-center">
                                <span class="font-semibold text-primary mr-1">{{ number_format($avgRating ?? 0, 1) }}</span>
                                <i class="fas fa-star text-yellow-400 text-sm"></i>
                            </div>
                        </div>
                        <div class="flex justify-between items-center pb-2 border-b">
                            <span class="text-gray-600">Total Ulasan</span>
                            <span class="font-semibold text-primary">{{ $ulasan->count() }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Status</span>
                            @if($buku->stok > 0)
                                <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded">Tersedia</span>
                            @else
                                <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded">Tidak Tersedia</span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="bg-gradient-to-br from-primary to-blue-600 p-6 rounded-lg shadow-xl text-white">
                    <h3 class="text-lg font-bold mb-3 flex items-center">
                        <i class="fas fa-shield-alt mr-2"></i>Mode Petugas
                    </h3>
                    <p class="text-sm mb-4">Anda sedang melihat halaman ini sebagai petugas. Anda dapat melihat informasi buku dan ulasan pengguna, namun tidak dapat memberikan rating atau ulasan.</p>
                    <div class="bg-white/20 p-3 rounded-lg">
                        <p class="text-xs flex items-center">
                            <i class="fas fa-eye mr-2"></i>Hanya Mode Lihat
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- DAFTAR ULASAN (FULL VERSION) --}}
        <div class="bg-white rounded-lg shadow-xl mt-6 overflow-hidden">
            <div class="bg-gradient-to-r from-primary to-blue-600 text-white p-4">
                <h2 class="text-2xl font-bold flex items-center">
                    <i class="fas fa-comments mr-2"></i>Ulasan Pembaca
                </h2>
            </div>
            
            <div class="max-h-96 overflow-y-auto custom-scrollbar p-4">
                @if($ulasan->count() > 0)
                    <div class="space-y-4">
                        @foreach($ulasan as $u)
                            <div class="border-b pb-4 last:border-b-0 hover:bg-gray-50 p-3 rounded-lg transition-colors">
                                <div class="flex items-start">
                                    <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center text-white mr-3 flex-shrink-0">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between">
                                            <b class="text-lg">{{ $u->name }}</b>
                                            <div class="flex items-center">
                                                @if(!is_null($u->user_review_rating))
                                                    <div class="flex text-yellow-400 text-sm">
                                                        {{ str_repeat('★', $u->user_review_rating) }}
                                                        {{ str_repeat('☆', 5 - $u->user_review_rating) }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <p class="text-gray-700 mt-1">{{ $u->isi_ulasan }}</p>
                                        <p class="text-xs text-gray-400 mt-2">
                                            <i class="far fa-clock mr-1"></i>{{ \Carbon\Carbon::parse($u->created_at)->locale('id')->translatedFormat('d F Y H:i') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-comment-slash text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500 italic">Belum ada ulasan dari pembaca.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>