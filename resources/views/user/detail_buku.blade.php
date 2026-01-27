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
        
        /* Animasi untuk rating bintang */
        .star-rating button:hover i,
        .star-rating button:focus i {
            transform: scale(1.2);
        }
        
        /* Efek glassmorphism untuk form komentar */
        .glass-effect {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        /* Animasi untuk tombol */
        .btn-animation {
            transition: all 0.3s ease;
        }
        .btn-animation:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        /* Animasi untuk tombol WhatsApp */
        .whatsapp-btn {
            position: relative;
            overflow: hidden;
        }
        .whatsapp-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }
        .whatsapp-btn:hover::before {
            left: 100%;
        }
        
        /* Style untuk input dengan tombol di dalamnya */
        .input-with-button {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .input-with-button textarea {
            padding-right: 40px;
        }
        
        .input-with-button button {
            position: absolute;
            right: 8px;
            bottom: 8px;
        }

        /* Style untuk modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s;
        }

        .modal-content {
            background-color: white;
            margin: 10% auto;
            padding: 20px;
            border-radius: 10px;
            width: 80%;
            max-width: 500px;
            text-align: center;
            animation: slideIn 0.3s;
            position: relative;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .close-modal {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 24px;
            cursor: pointer;
            color: #aaa;
        }

        .close-modal:hover {
            color: #000;
        }

        .checkmark {
            font-size: 60px;
            color: #28a745;
            margin: 20px 0;
        }

        /* Print styles */
        @media print {
            body * {
                visibility: hidden;
            }
            .print-area, .print-area * {
                visibility: visible;
            }
            .print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-100 to-blue-50 min-h-screen">
    {{-- NAVBAR --}}
    <nav class="bg-primary p-4 text-white flex justify-between shadow-lg">
        <a href="{{ route('user.kategori') }}" class="hover:underline flex items-center btn-animation">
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
        {{-- NOTIFIKASI ERROR SAJA --}}
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- KOLOM KIRI: DETAIL BUKU & FORM PEMINJAMAN --}}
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

                {{-- FORM PEMINJAMAN --}}
                <div class="bg-white p-6 rounded-lg shadow-xl">
                    <h2 class="text-xl font-bold mb-4 flex items-center">
                        <i class="fas fa-hand-holding-heart mr-2 text-primary"></i>Ajukan Peminjaman
                    </h2>

                    {{-- TOMBOL UNTUK MENAMPILKAN ERROR VALIDASI --}}
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                <div>
                                    <strong>Perhatian!</strong> Ada kesalahan pada pengisian form:
                                    <ul class="mt-1 list-disc list-inside">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <form action="{{ route('user.pinjam', ['id' => $buku->id]) }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-layer-group mr-1 text-primary"></i>Jumlah
                            </label>
                            <input type="number" name="jumlah" min="1" max="{{ $buku->stok }}" value="{{ old('jumlah', '1') }}" required
                                   class="w-full border border-gray-300 rounded-md p-2 focus:ring-primary focus:border-primary">
                            {{-- PESAN ERROR UNTUK FIELD JUMLAH --}}
                            @error('jumlah')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-calendar-alt mr-1 text-primary"></i>Tanggal Kembali
                            </label>
                            <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}" required
                                   class="w-full border border-gray-300 rounded-md p-2 focus:ring-primary focus:border-primary">
                            {{-- PESAN ERROR UNTUK FIELD TANGGAL KEMBALI --}}
                            @error('tanggal_kembali')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors btn-animation flex items-center justify-center">
                            <i class="fas fa-hand-holding-heart mr-2"></i>Pinjam Buku
                        </button>
                    </form>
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
                
                <div class="bg-gradient-to-br from-green-500 to-green-600 p-6 rounded-lg shadow-xl text-white">
                    <h3 class="text-lg font-bold mb-3 flex items-center">
                        <i class="fab fa-whatsapp mr-2"></i>Butuh Bantuan?
                    </h3>
                    <p class="text-sm mb-4">Jika Anda memiliki pertanyaan tentang buku ini, jangan ragu untuk menghubungi kami melalui WhatsApp.</p>
                    <a href="https://wa.me/6281314538535?text=Halo%2C%20saya%20tertarik%20dengan%20buku%20{{ urlencode($buku->name) }}.%20Bisakah%20Anda%20membantu%20saya%3F" 
                       target="_blank" 
                       class="bg-white text-green-600 px-4 py-2 rounded-md font-semibold hover:bg-gray-100 transition-colors btn-animation whatsapp-btn w-full inline-flex items-center justify-center">
                        <i class="fab fa-whatsapp mr-2"></i>Hubungi via WhatsApp
                    </a>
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
                        <p class="text-gray-500 italic">Belum ada ulasan. Jadilah yang pertama!</p>
                    </div>
                @endif
            </div>
            
            {{-- FORM RATING & ULASAN DI BAWAH --}}
            <div class="glass-effect p-4 border-t">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- FORM RATING --}}
                    <div class="bg-white p-4 rounded-lg shadow-md">
                        <h3 class="font-bold mb-2 flex items-center">
                            <i class="fas fa-star mr-2 text-yellow-400"></i>Beri Rating
                        </h3>
                        <form action="{{ route('user.rating', ['categoryId' => $buku->id]) }}" method="POST">
                            @csrf
                            <div class="star-rating flex justify-center gap-1 text-2xl text-yellow-400">
                                @for($i = 1; $i <= 5; $i++)
                                    <button type="submit" name="rating" value="{{ $i }}" class="hover:scale-110 transition-all duration-200 focus:outline-none">
                                        <i class="{{ $i <= ($userRating ?? 0) ? 'fas' : 'far' }} fa-star"></i>
                                    </button>
                                @endfor
                            </div>
                        </form>
                    </div>
                    
                    {{-- FORM ULASAN --}}
                    <div class="bg-white p-4 rounded-lg shadow-md">
                        <h3 class="font-bold mb-2 flex items-center">
                            <i class="fas fa-pen mr-2 text-primary"></i>Tulis Ulasan
                        </h3>
                        <form action="{{ route('user.ulasan', ['categoryId' => $buku->id]) }}" method="POST">
                            @csrf
                            <div class="input-with-button">
                                <textarea name="isi_ulasan" required rows="1"
                                          class="w-full border border-gray-300 rounded-md p-2 focus:ring-primary focus:border-primary resize-none"
                                          placeholder="Bagikan pendapatmu tentang buku ini..."
                                          onkeypress="if(event.keyCode === 13 && !event.shiftKey) { event.preventDefault(); this.form.submit(); }">{{ old('isi_ulasan') }}</textarea>
                                <button type="submit" class="text-gray-500 hover:text-gray-700 transition-colors">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                            @error('isi_ulasan')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Success -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <span class="close-modal no-print">&times;</span>
            <div class="print-area">
                <div class="checkmark">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2 class="text-2xl font-bold mb-2">Permintaan Berhasil Dikirim!</h2>
                <p class="text-gray-600 mb-4">Permintaan peminjaman buku "{{ $buku->name }}" telah berhasil dikirim. Silakan tunggu konfirmasi dari admin.</p>
                <p class="text-sm text-gray-500 mb-4">Tanggal Pengajuan: {{ date('d F Y') }}</p>
                <p class="text-sm text-gray-500 mb-4">Peminjam: {{ auth()->user()->name }}</p>
                <div class="flex justify-center space-x-3 no-print">
                    <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                        <i class="fas fa-print mr-2"></i>Cetak
                    </button>
                    <button onclick="closeModal()" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition-colors">
                        <i class="fas fa-times mr-2"></i>Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Cek jika ada session success, maka tampilkan modal
        @if(session('success'))
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('successModal').style.display = 'block';
            });
        @endif

        // Fungsi untuk menutup modal
        function closeModal() {
            document.getElementById('successModal').style.display = 'none';
        }

        // Event listener untuk tombol close
        document.querySelector('.close-modal').addEventListener('click', closeModal);

        // Menutup modal ketika klik di luar modal
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('successModal');
            if (event.target === modal) {
                closeModal();
            }
        });
    </script>
</body>
</html>