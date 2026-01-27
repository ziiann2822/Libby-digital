<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Petugas | Goperpus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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
        :root {
            --primary-blue: #0d6efd;
            --dark-blue: #0a58ca;
            --light-blue: #e7f1ff;
            --success-green: #198754;
            --warning-orange: #fd7e14;
            --danger-red: #dc3545;
        }
        
        body {
            background: #f8f9fa;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"><g fill="none" fill-rule="evenodd"><g fill="%23000000" fill-opacity="0.02"><path d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/></g></g></svg>') repeat;
            z-index: -1;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.1);
        }
        
        .card {
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            border: none;
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            color: white;
            border-radius: 16px 16px 0 0 !important;
            font-weight: 600;
            padding: 1.25rem;
            border: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        /* TOMBOL TAMBAH YANG MENARIK */
        .btn-add-petugas {
            background: linear-gradient(135deg, #ffffff, #f8f9fa);
            color: var(--primary-blue);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            font-size: 0.9rem;
            position: relative;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            z-index: 1;
        }
        
        .btn-add-petugas::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.5s;
            z-index: -1;
        }
        
        .btn-add-petugas:hover::before {
            left: 100%;
        }
        
        .btn-add-petugas:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.25);
            background: linear-gradient(135deg, #ffffff, #e9ecef);
            color: var(--dark-blue);
        }
        
        .btn-add-petugas:active {
            transform: translateY(-1px) scale(1.02);
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
        }
        
        .btn-add-petugas i {
            font-size: 1.1rem;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }
        
        .btn-add-petugas:hover i {
            animation: rotate 0.5s ease-in-out;
        }
        
        @keyframes rotate {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(90deg);
            }
        }
        
        /* Efek sparkle untuk tombol */
        .btn-add-petugas::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(255, 255, 255, 0.8);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%);
            transform-origin: 50% 50%;
        }
        
        .btn-add-petugas:focus:not(:active)::after {
            animation: sparkle 0.6s ease-out;
        }
        
        @keyframes sparkle {
            0% {
                transform: scale(0, 0);
                opacity: 1;
            }
            100% {
                transform: scale(20, 20);
                opacity: 0;
            }
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            border: none;
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            font-weight: 500;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
        }

        .table-container {
            padding: 1.5rem;
            overflow-x: auto;
        }
        
        .table {
            border-radius: 8px;
            overflow: hidden;
            width: 100%;
        }
        
        .table thead th {
            background: linear-gradient(135deg, var(--light-blue), #d0ebff);
            border: none;
            color: var(--dark-blue);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            padding: 1rem;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .table tbody tr {
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease-in-out;
        }
        
        .table tbody tr:hover {
            background: linear-gradient(90deg, rgba(13, 110, 253, 0.05), rgba(13, 110, 253, 0.1));
            transform: scale(1.01);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }
        
        .table .contact-info {
            font-size: 0.9rem;
            color: #495057;
        }
        
        .table .contact-info i {
            color: #6c757d;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .action-buttons button {
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.2s;
            padding: 0.4rem 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        
        .action-buttons button:hover {
            transform: scale(1.05);
        }
        
        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }
        
        .modal-header {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            color: white;
            border-radius: 16px 16px 0 0;
            border: none;
            padding: 1.5rem;
        }
        
        .modal-body {
            padding: 2rem;
            background: white;
        }

        .form-section {
            padding: 1.5rem;
            border-radius: 10px;
            background-color: #f8f9fa;
            margin-bottom: 1.5rem;
            border: 1px solid #e9ecef;
        }
        .form-section-title {
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 1rem;
            font-size: 1.1rem;
            border-bottom: 2px solid #e0e7ff;
            padding-bottom: 0.5rem;
        }
        
        .form-control:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
            border-radius: 8px;
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        
        .input-group-text {
            background: linear-gradient(135deg, var(--light-blue), #d0ebff);
            border: 1px solid #ced4da;
            color: var(--dark-blue);
            font-weight: 500;
        }
        
        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.5rem;
            font-weight: 500;
        }
        
        .page-title {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }
        
        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 20px;
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 5rem;
            color: var(--primary-blue);
            margin-bottom: 1.5rem;
        }
        
        .avatar-sm {
            font-weight: bold;
            font-size: 1.1rem;
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, rgba(25, 135, 84, 0.1), rgba(25, 135, 84, 0.2));
            border: 1px solid rgba(25, 135, 84, 0.3);
            color: var(--success-green);
            font-weight: 500;
            border-radius: 20px;
        }
        
        .search-container {
            position: relative;
        }
        
        .search-container .input-group {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border-radius: 10px;
            overflow: hidden;
            background: white;
        }
        
        .search-container input:focus {
            box-shadow: none;
        }
        
        .stats-badge {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.25);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, var(--warning-orange), #e8590c);
            border: none;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, var(--danger-red), #bb2d3b);
            border: none;
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d, #495057);
            border: none;
        }
        
        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            z-index: 1000;
            display: none;
            min-width: 10rem;
            padding: 0.5rem 0;
            margin: 0.125rem 0 0;
            font-size: 1rem;
            color: #212529;
            text-align: left;
            list-style: none;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid rgba(0,0,0,.15);
            border-radius: 0.25rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        
        .dropdown:hover .dropdown-menu {
            display: block;
        }
        
        .decoration-circle {
            position: fixed;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(13, 110, 253, 0.05), rgba(13, 110, 253, 0.1));
            z-index: -1;
        }
        
        .decoration-circle-1 {
            width: 300px;
            height: 300px;
            top: -150px;
            right: -150px;
        }
        
        .decoration-circle-2 {
            width: 200px;
            height: 200px;
            bottom: -100px;
            left: -100px;
        }

        /* Success Modal Styles */
        .success-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        
        .success-modal-content {
            background-color: white;
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideDown 0.3s ease-out;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .success-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        
        .success-icon.check {
            color: var(--success-green);
        }
        
        .success-icon.trash {
            color: var(--danger-red);
        }
        
        .success-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .success-message {
            color: #6c757d;
            margin-bottom: 1.5rem;
        }
        
        .success-button {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .success-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
        }
        
        /* Print Button Styles */
        .btn-print {
            background: linear-gradient(135deg, #6c757d, #495057);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            padding: 0.6rem 1.2rem;
            transition: all 0.2s;
        }
        
        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(108, 117, 125, 0.3);
        }
        
        /* Print Styles */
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
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .action-buttons {
                flex-direction: column;
            }
            
            .action-buttons button {
                width: 100%;
                justify-content: center;
            }
            
            .btn-add-petugas {
                padding: 0.5rem 1rem;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body class="min-h-screen">

<!-- Decorative Elements -->
<div class="decoration-circle decoration-circle-1"></div>
<div class="decoration-circle decoration-circle-2"></div>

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
   class="text-white hover:text-primary-light transition-all duration-200 font-medium hover:border-b-2 hover:border-white pb-1">
    Kategori Buku
</a>

                    <!-- Dropdown Menu Data -->
                    <div class="dropdown">
                        <button class="text-white hover:text-primary-light transition-all duration-200 font-medium hover:border-b-2 hover:border-white pb-1 flex items-center space-x-1">
                            <span>Data</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div class="dropdown-menu">
                            <a href="{{ route('admin.petugas') }}" class="block px-4 py-3 text-gray-700 hover:bg-primary hover:text-white transition-colors duration-200 rounded-t-lg border-b border-gray-100">
                                <i class="fas fa-user-tie mr-2"></i>Data Petugas
                            </a>
                            <a href="{{ route('admin.user') }}" class="block px-4 py-3 text-gray-700 hover:bg-primary hover:text-white transition-colors duration-200 rounded-b-lg">
                                <i class="fas fa-users mr-2"></i>Data User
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
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden lg:hidden pb-4">
            <div class="flex flex-col space-y-2">
                <a href="{{ route('admin.home') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200">
                    Home
                </a>
                <a href="{{ route('admin.kategori') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200">
                    Kategori Buku
                </a>
                <div class="border-t border-primary-dark pt-2 mt-2">
                    <p class="text-white text-sm font-medium mb-2 px-3">Data</p>
                    <a href="{{ route('admin.petugas') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200 block pl-6">
                        <i class="fas fa-user-tie mr-2"></i>Data Petugas
                    </a>
                    <a href="{{ route('admin.user') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200 block pl-6">
                        <i class="fas fa-users mr-2"></i>Data User
                    </a>
                </div>
                <div class="border-t border-primary-dark pt-2 mt-2">
                    <a href="{{ route('admin.profile.show') }}" class="text-white hover:bg-primary-dark px-3 py-2 rounded-lg transition-colors duration-200 flex items-center">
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

<div class="container mt-4 print-area">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="page-title">
            <i class="bi bi-people-fill me-2"></i>Data Petugas
            <small class="text-muted fs-6 ms-2">Kelola informasi petugas perpustakaan</small>
        </h3>
        <div class="d-flex align-items-center gap-3 no-print">
            <div class="search-container">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control" placeholder="Cari petugas..." id="searchInput" style="border-left: none;">
                </div>
            </div>
            <div class="stats-badge">
                <i class="bi bi-people-fill"></i>
                <span>{{ count($petugas) }} Petugas</span>
            </div>
            <button class="btn btn-print" onclick="printTable()">
                <i class="bi bi-printer me-2"></i>Print
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- TABLE -->
    <div class="card glass-effect">
        <div class="card-header">
            <span class="fw-bold fs-5">
                <i class="bi bi-table me-2"></i>Daftar Petugas Perpustakaan
            </span>
            <!-- TOMBOL TAMBAH YANG MENARIK -->
            <button class="btn-add-petugas no-print" onclick="openAddModal()">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Tambah Petugas</span>
            </button>
        </div>
        <div class="table-container">
            @if(count($petugas) > 0)
            <table class="table table-hover mb-0" id="petugasTable">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">Nama</th>
                        <th width="20%">Email</th>
                        <th width="20%">Alamat</th>
                        <th width="15%">Nomor Telepon</th>
                        <th width="10%">Status</th>
                        <th width="10%" class="no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($petugas as $p)
                    <tr>
                        <td class="fw-bold">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm rounded-circle d-flex align-items-center justify-content-center text-white me-3" style="width: 40px; height: 40px;">
                                    {{ substr($p->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $p->name }}</div>
                                    <small class="text-muted">Petugas</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-envelope me-2 text-muted"></i>
                                {{ $p->email }}
                            </div>
                        </td>
                        <td class="contact-info" title="{{ $p->alamat ?? 'Tidak ada alamat' }}">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-geo-alt me-2"></i>
                                <span class="text-truncate" style="max-width: 200px; display: inline-block;">
                                    {{ $p->alamat ?? '-' }}
                                </span>
                            </div>
                        </td>
                        <td class="contact-info">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-telephone me-2"></i>
                                {{ $p->nomor_telepon ?? '-' }}
                            </div>
                        </td>
                        <td>
                            <span class="status-badge">
                                <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i>
                                Aktif
                            </span>
                        </td>
                        <td class="no-print">
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-warning text-white" onclick="openEditModal({{ $p->id }}, '{{ $p->name }}', '{{ $p->email }}', '{{ $p->alamat ?? '' }}', '{{ $p->nomor_telepon ?? '' }}')" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="openDeleteModal({{ $p->id }}, '{{ $p->name }}')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h4 class="fw-bold">Belum ada data petugas</h4>
                <p class="text-muted">Tambahkan petugas baru untuk memulai</p>
                <!-- TOMBOL TAMBAH YANG MENARIK DI EMPTY STATE -->
                <button class="btn-add-petugas mt-3 no-print" onclick="openAddModal()">
                    <i class="bi bi-plus-circle-fill"></i>
                    <span>Tambah Petugas</span>
                </button>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- MODAL TAMBAH PETUGAS -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalLabel">
                    <i class="bi bi-person-plus-fill me-2"></i>Tambah Petugas Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('admin.petugas.store') }}" id="addForm">
                @csrf
                <div class="modal-body">
                    <!-- PERBAIKAN TAMPILAN: Mengelompokkan form -->
                    <div class="form-section">
                        <div class="form-section-title">Informasi Akun</div>
                        <div class="mb-3">
                            <label for="addName" class="form-label">
                                <i class="bi bi-person me-1"></i>Nama Lengkap
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="name" id="addName" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="form-section-title">Informasi Kontak</div>
                        <div class="mb-3">
                            <label for="addEmail" class="form-label">
                                <i class="bi bi-envelope me-1"></i>Email
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" id="addEmail" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="addAlamat" class="form-label">
                                <i class="bi bi-geo-alt me-1"></i>Alamat
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" name="alamat" id="addAlamat" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="addNomorTelepon" class="form-label">
                                <i class="bi bi-telephone me-1"></i>Nomor Telepon
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                <input type="text" name="nomor_telepon" id="addNomorTelepon" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="form-section-title">Keamanan</div>
                        <div class="mb-3">
                            <label for="addPassword" class="form-label">
                                <i class="bi bi-lock me-1"></i>Password
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" id="addPassword" class="form-control" required>
                                <button class="btn btn-outline-secondary" type="button" id="toggleAddPassword">
                                    <i class="bi bi-eye" id="toggleAddPasswordIcon"></i>
                                </button>
                            </div>
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>Password minimal 6 karakter
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="addPasswordConfirm" class="form-label">
                                <i class="bi bi-lock-fill me-1"></i>Konfirmasi Password
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" name="password_confirmation" id="addPasswordConfirm" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT PETUGAS -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">
                    <i class="bi bi-pencil-square me-2"></i>Edit Data Petugas
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" name="id" id="editId">
                    
                    <!-- PERBAIKAN TAMPILAN: Mengelompokkan form -->
                    <div class="form-section">
                        <div class="form-section-title">Informasi Akun</div>
                        <div class="mb-3">
                            <label for="editName" class="form-label">
                                <i class="bi bi-person me-1"></i>Nama Lengkap
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="name" id="editName" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="form-section-title">Informasi Kontak</div>
                        <div class="mb-3">
                            <label for="editEmail" class="form-label">
                                <i class="bi bi-envelope me-1"></i>Email
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" id="editEmail" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="editAlamat" class="form-label">
                                <i class="bi bi-geo-alt me-1"></i>Alamat
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" name="alamat" id="editAlamat" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="editNomorTelepon" class="form-label">
                                <i class="bi bi-telephone me-1"></i>Nomor Telepon
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                <input type="text" name="nomor_telepon" id="editNomorTelepon" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="form-section-title">Keamanan</div>
                        <div class="mb-3">
                            <label for="editPassword" class="form-label">
                                <i class="bi bi-lock me-1"></i>Password Baru
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" id="editPassword" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
                                <button class="btn btn-outline-secondary" type="button" id="toggleEditPassword">
                                    <i class="bi bi-eye" id="toggleEditPasswordIcon"></i>
                                </button>
                            </div>
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>Kosongkan jika tidak ingin mengubah password
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-warning text-white">
                        <i class="bi bi-check-circle me-1"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL HAPUS PETUGAS -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-exclamation-circle text-danger" style="font-size: 4rem;"></i>
                <h4 class="mt-3">Apakah Anda yakin?</h4>
                <p>Anda akan menghapus data petugas <strong id="deleteName"></strong></p>
                <p class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Batal
                </button>
                <form method="POST" action="" id="deleteForm">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- SUCCESS MODAL -->
<div class="success-modal" id="successModal">
    <div class="success-modal-content">
        <div class="success-icon" id="successIcon">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <div class="success-title" id="successTitle">Berhasil!</div>
        <div class="success-message" id="successMessage">Data petugas berhasil disimpan.</div>
        <button class="success-button" onclick="closeSuccessModal()">OK</button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Mobile menu toggle
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        menu.classList.toggle('hidden');
    }
    
    // Function to open Add Modal
    function openAddModal() {
        const addModal = new bootstrap.Modal(document.getElementById('addModal'));
        // Reset form fields
        document.getElementById('addName').value = '';
        document.getElementById('addEmail').value = '';
        document.getElementById('addAlamat').value = '';
        document.getElementById('addNomorTelepon').value = '';
        document.getElementById('addPassword').value = '';
        document.getElementById('addPasswordConfirm').value = '';
        addModal.show();
    }

    // Function to open Edit Modal
    function openEditModal(id, name, email, alamat, nomor_telepon) {
        const editModal = new bootstrap.Modal(document.getElementById('editModal'));
        document.getElementById('editId').value = id;
        document.getElementById('editName').value = name;
        document.getElementById('editEmail').value = email;
        document.getElementById('editAlamat').value = alamat;
        document.getElementById('editNomorTelepon').value = nomor_telepon;
        document.getElementById('editPassword').value = '';
        
        // Set form action dynamically
        document.getElementById('editForm').action = `/admin/petugas/${id}`;
        
        editModal.show();
    }

    // Function to open Delete Modal
    function openDeleteModal(id, name) {
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        document.getElementById('deleteName').textContent = name;
        
        // Set form action dynamically
        document.getElementById('deleteForm').action = `/admin/petugas/${id}`;
        
        deleteModal.show();
    }

    // Toggle password visibility for add form
    document.getElementById('toggleAddPassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('addPassword');
        const icon = document.getElementById('toggleAddPasswordIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });

    // Toggle password visibility for edit form
    document.getElementById('toggleEditPassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('editPassword');
        const icon = document.getElementById('toggleEditPasswordIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });

    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
            const email = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
            const alamat = row.querySelector('td:nth-child(4)').textContent.toLowerCase();
            const nomorTelepon = row.querySelector('td:nth-child(5)').textContent.toLowerCase();
            
            if (name.includes(searchValue) || email.includes(searchValue) || alamat.includes(searchValue) || nomorTelepon.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
    
    // Success Modal Functions
    function showSuccessModal(title, message, type = 'check') {
        const modal = document.getElementById('successModal');
        const icon = document.getElementById('successIcon');
        const titleElement = document.getElementById('successTitle');
        const messageElement = document.getElementById('successMessage');
        
        // Set content
        titleElement.textContent = title;
        messageElement.textContent = message;
        
        // Set icon based on type
        if (type === 'check') {
            icon.innerHTML = '<i class="bi bi-check-circle-fill"></i>';
            icon.className = 'success-icon check';
        } else if (type === 'trash') {
            icon.innerHTML = '<i class="bi bi-trash3-fill"></i>';
            icon.className = 'success-icon trash';
        }
        
        // Show modal
        modal.style.display = 'flex';
    }
    
    function closeSuccessModal() {
        document.getElementById('successModal').style.display = 'none';
    }
    
    // Print Function
    function printTable() {
        window.print();
    }
    
    // Check for success message from session and show modal
    document.addEventListener('DOMContentLoaded', function() {
        // Check if there's a success message in the session
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
            const message = successAlert.querySelector('div').textContent;
            
            // Determine the type of operation based on the message
            let title, type;
            if (message.includes('ditambahkan') || message.includes('tambah')) {
                title = 'Petugas Berhasil Ditambahkan!';
                type = 'check';
            } else if (message.includes('diubah') || message.includes('update') || message.includes('edit')) {
                title = 'Petugas Berhasil Diubah!';
                type = 'check';
            } else if (message.includes('dihapus') || message.includes('hapus')) {
                title = 'Petugas Berhasil Dihapus!';
                type = 'trash';
            } else {
                title = 'Berhasil!';
                type = 'check';
            }
            
            // Show the modal after a short delay
            setTimeout(() => {
                showSuccessModal(title, message, type);
            }, 500);
            
            // Hide the original alert
            successAlert.style.display = 'none';
        }
    });
</script>
</body>
</html>