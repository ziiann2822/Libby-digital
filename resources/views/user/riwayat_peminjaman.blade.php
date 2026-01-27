<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Goperpus | Riwayat Peminjaman</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @media print {
            body {
                background-color: white !important;
                font-size: 12px;
            }
            
            .no-print {
                display: none !important;
            }
            
            .print-break {
                page-break-inside: avoid;
            }
            
            .print-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 20px;
                border-bottom: 2px solid #333;
                padding-bottom: 10px;
            }
            
            .print-logo {
                display: flex;
                align-items: center;
            }
            
            .print-logo img {
                height: 40px;
                width: 40px;
                margin-right: 10px;
            }
            
            .print-date {
                font-size: 11px;
                color: #666;
            }
            
            .print-title {
                text-align: center;
                margin: 15px 0;
                font-size: 18px;
                font-weight: bold;
            }
            
            .print-user-info {
                margin-bottom: 20px;
                padding: 10px;
                border: 1px solid #ddd;
                background-color: #f9f9f9;
            }
            
            .print-table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }
            
            .print-table th, 
            .print-table td {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: left;
            }
            
            .print-table th {
                background-color: #f2f2f2;
                font-weight: bold;
            }
            
            .print-footer {
                margin-top: 30px;
                text-align: right;
                font-size: 11px;
                color: #666;
            }
            
            .print-status {
                padding: 2px 6px;
                border-radius: 4px;
                font-size: 10px;
                font-weight: bold;
            }
            
            .status-menunggu {
                background-color: #f3f4f6;
                color: #374151;
            }
            
            .status-dipinjam {
                background-color: #fef3c7;
                color: #92400e;
            }
            
            .status-pengembalian {
                background-color: #dbeafe;
                color: #1e40af;
            }
            
            .status-dikembalikan {
                background-color: #d1fae5;
                color: #065f46;
            }
            
            .status-ditolak {
                background-color: #fee2e2;
                color: #991b1b;
            }
        }
    </style>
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
</head>
<body class="bg-gray-50 min-h-screen">

{{-- NAVBAR USER --}}
<nav class="bg-primary shadow-lg sticky top-0 z-50 no-print">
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
                    <a href="{{ route('user.home') }}" class="text-white hover:text-primary-light transition-all duration-200 font-medium hover:border-b-2 hover:border-white pb-1">
                        Home
                    </a>
                    
                    <a href="{{ route('user.kategori') }}" class="text-white hover:text-primary-light transition-all duration-200 font-medium hover:border-b-2 hover:border-white pb-1">
                        Kategori Buku
                    </a>

                    <a href="{{ route('user.riwayat') }}" class="text-white hover:text-primary-light transition-all duration-200 font-medium border-b-2 border-white pb-1">
                        Pinjaman Saya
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
                <a href="{{ route('user.profile.index') }}" class="text-white hover:text-primary-light transition-all duration-200 flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-primary-dark">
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
                <a href="{{ route('user.home') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200">
                    <i class="fas fa-home mr-2"></i>Home
                </a>
                <a href="{{ route('user.kategori') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200">
                    <i class="fas fa-book mr-2"></i>Kategori Buku
                </a>
                <a href="{{ route('user.riwayat') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200">
                    <i class="fas fa-bookmark mr-2"></i>Pinjaman Saya
                </a>
                <div class="border-t border-primary-dark pt-2 mt-2">
                    <a href="{{ route('user.profile.index') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200 block">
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
    <!-- Header Section -->
    <div class="bg-white rounded-xl shadow-lg p-8 mb-8 print-break">
        <div class="flex flex-col md:flex-row justify-between items-center mb-6">
            <div class="text-gray-800 mb-4 md:mb-0">
                <h1 class="text-3xl font-bold mb-2 flex items-center">
                    <i class="fas fa-history mr-3 text-primary"></i>
                    Riwayat Peminjaman
                </h1>
                <p class="text-gray-600">Lihat status dan riwayat peminjaman buku Anda</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3">
                <button onclick="window.print()" 
                        class="bg-green-600 hover:bg-green-700 text-white font-medium px-6 py-3 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md flex items-center justify-center no-print">
                    <i class="fas fa-print mr-2"></i>
                    Cetak Riwayat
                </button>
                <a href="{{ route('user.kategori') }}" 
                   class="bg-primary hover:bg-primary-dark text-white font-medium px-6 py-3 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md flex items-center justify-center">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke Kategori Buku
                </a>
            </div>
        </div>
        
        <!-- User Info Card -->
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-6 border border-blue-100">
            <div class="flex items-center">
                <div class="bg-primary text-white rounded-full w-12 h-12 flex items-center justify-center mr-4">
                    <i class="fas fa-user text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Nama Peminjam</p>
                    <p class="text-lg font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Lihat Pengingat Petugas (Dipindahkan ke luar tabel) -->
    @if($riwayat->some(function($item) { return in_array($item->status, ['dipinjam', 'pengembalian']); }))
        <div class="bg-orange-50 border border-orange-200 rounded-xl p-4 mb-6 flex items-center justify-between no-print">
            <div class="flex items-center">
                <div class="bg-orange-500 text-white rounded-full w-10 h-10 flex items-center justify-center mr-3">
                    <i class="fas fa-bell"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-800">Pengingat Peminjaman</p>
                    <p class="text-sm text-gray-600">Lihat pengingat dari petugas terkait buku yang sedang Anda pinjam</p>
                </div>
            </div>
            <a href="{{ route('user.pengingat') }}" 
               class="bg-orange-500 hover:bg-orange-600 text-white font-medium px-4 py-2 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md flex items-center">
                <i class="fas fa-bell mr-2"></i>
                Lihat Pengingat Petugas
            </a>
        </div>
    @endif

    <!-- Tabel Riwayat Peminjaman -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden print-break">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                <i class="fas fa-table mr-2 text-primary"></i>
                Daftar Peminjaman
            </h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Buku</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Pinjam</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Kembali</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                @forelse($riwayat as $item)
                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $item->nama_buku }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->jumlah }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->tanggal_pinjam }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->tanggal_kembali ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($item->status == 'menunggu')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 print-status status-menunggu">
                                    <i class="fas fa-clock mr-1 no-print"></i>
                                    Menunggu Persetujuan
                                </span>
                            @elseif($item->status == 'dipinjam')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 print-status status-dipinjam">
                                    <i class="fas fa-book mr-1 no-print"></i>
                                    Dipinjam
                                </span>
                            @elseif($item->status == 'pengembalian')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 print-status status-pengembalian">
                                    <i class="fas fa-sync-alt mr-1 no-print"></i>
                                    Pengembalian Diproses
                                </span>
                            @elseif($item->status == 'dikembalikan')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 print-status status-dikembalikan">
                                    <i class="fas fa-check-circle mr-1 no-print"></i>
                                    Dikembalikan
                                </span>
                            @elseif($item->status == 'ditolak')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 print-status status-ditolak">
                                    <i class="fas fa-times-circle mr-1 no-print"></i>
                                    Ditolak
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm no-print">
                            {{-- AJUKAN PENGEMBALIAN --}}
                            @if($item->status == 'dipinjam')
                                <form action="{{ route('user.pengembalian', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Ajukan pengembalian buku ini?')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-200">
                                        <i class="fas fa-undo mr-1"></i>
                                        Ajukan Pengembalian
                                    </button>
                                </form>
                            @endif

                            {{-- STATUS LAIN --}}
                            @if(in_array($item->status, ['menunggu']))
                                <span class="text-xs text-gray-500 italic flex items-center">
                                    <i class="fas fa-hourglass-half mr-1"></i>
                                    Sedang diproses petugas
                                </span>
                            @elseif(in_array($item->status, ['dikembalikan', 'ditolak']))
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-inbox text-gray-300 text-5xl mb-4"></i>
                                <p class="text-gray-500 text-lg">Belum ada riwayat peminjaman</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Print Header (Hidden on screen, visible when printing) -->
<div class="print-header hidden print:block">
    <div class="print-logo">
        <img src="{{ asset('assets/logo.png') }}" alt="Goperpus Logo">
        <div>
            <h2 class="text-xl font-bold">Goperpus</h2>
            <p class="text-sm">Sistem Perpustakaan Digital</p>
        </div>
    </div>
    <div class="print-date">
        <p>Tanggal Cetak: {{ date('d F Y') }}</p>
    </div>
</div>

<!-- Print Title (Hidden on screen, visible when printing) -->
<div class="print-title hidden print:block">
    RIWAYAT PEMINJAMAN BUKU
</div>

<!-- Print User Info (Hidden on screen, visible when printing) -->
<div class="print-user-info hidden print:block">
    <p><strong>Nama Peminjam:</strong> {{ auth()->user()->name }}</p>
</div>

<!-- Print Footer (Hidden on screen, visible when printing) -->
<div class="print-footer hidden print:block">
    <p>Dokumen ini dicetak dari Sistem Perpustakaan Goperpus</p>
    <p>Halaman <span class="page-number"></span> dari <span class="page-count"></span></p>
</div>

<script>
    // Mobile menu toggle
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        menu.classList.toggle('hidden');
    }
    
    // Add page numbers for print
    window.addEventListener('beforeprint', function() {
        // This function will be called before printing
        document.querySelectorAll('.page-number').forEach(el => {
            el.textContent = '1';
        });
        document.querySelectorAll('.page-count').forEach(el => {
            el.textContent = '1';
        });
    });
</script>
</body>
</html>