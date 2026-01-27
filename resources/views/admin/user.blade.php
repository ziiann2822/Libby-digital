<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User | Goperpus</title>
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
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            border: none;
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .table {
            border-radius: 8px;
            overflow: hidden;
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
        }
        
        .table tbody tr {
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .table tbody tr:hover {
            background: linear-gradient(90deg, rgba(13, 110, 253, 0.05), rgba(13, 110, 253, 0.1));
        }
        
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }
        
        .action-buttons button {
            margin-right: 5px;
            border-radius: 6px;
            font-weight: 500;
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
        
        .floating-button {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            color: white;
            border: none;
            box-shadow: 0 8px 25px rgba(13, 110, 253, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            z-index: 1000;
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
            font-weight: 500;
            border-radius: 20px;
        }
        
        .status-badge.active {
            background: linear-gradient(135deg, rgba(25, 135, 84, 0.1), rgba(25, 135, 84, 0.2));
            border: 1px solid rgba(25, 135, 84, 0.3);
            color: var(--success-green);
        }
        
        .status-badge.blocked {
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.1), rgba(220, 53, 69, 0.2));
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: var(--danger-red);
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
        
        .btn-success {
            background: linear-gradient(135deg, var(--success-green), #157347);
            border: none;
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d, #495057);
            border: none;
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
        
        /* Perbaikan untuk dropdown */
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
        
        /* Decorative elements */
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
        
        .success-icon.lock {
            color: var(--warning-orange);
        }
        
        .success-icon.trash {
            color: var(--danger-red);
            animation: shake 0.5s;
            animation-iteration-count: 2;
        }
        
        @keyframes shake {
            0% { transform: translate(1px, 1px) rotate(0deg); }
            10% { transform: translate(-1px, -2px) rotate(-1deg); }
            20% { transform: translate(-3px, 0px) rotate(1deg); }
            30% { transform: translate(3px, 2px) rotate(0deg); }
            40% { transform: translate(1px, -1px) rotate(1deg); }
            50% { transform: translate(-1px, 2px) rotate(-1deg); }
            60% { transform: translate(-3px, 1px) rotate(0deg); }
            70% { transform: translate(3px, 1px) rotate(-1deg); }
            80% { transform: translate(-1px, -1px) rotate(1deg); }
            90% { transform: translate(1px, 2px) rotate(0deg); }
            100% { transform: translate(1px, -2px) rotate(-1deg); }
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

        /* Delete Confirmation Modal */
        .delete-modal {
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
        
        .delete-modal-content {
            background-color: white;
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideDown 0.3s ease-out;
        }
        
        .delete-icon {
            font-size: 4rem;
            color: var(--danger-red);
            margin-bottom: 1rem;
        }
        
        .delete-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #333;
        }
        
        .delete-message {
            color: #6c757d;
            margin-bottom: 1.5rem;
        }
        
        .delete-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        
        .btn-cancel {
            background: linear-gradient(135deg, #6c757d, #495057);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-cancel:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(108, 117, 125, 0.3);
        }
        
        .btn-confirm-delete {
            background: linear-gradient(135deg, var(--danger-red), #bb2d3b);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-confirm-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(220, 53, 69, 0.3);
        }
        
        /* Block Confirmation Modal */
        .block-modal {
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
        
        .block-modal-content {
            background-color: white;
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideDown 0.3s ease-out;
        }
        
        .block-icon {
            font-size: 4rem;
            color: var(--warning-orange);
            margin-bottom: 1rem;
        }
        
        .block-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #333;
        }
        
        .block-message {
            color: #6c757d;
            margin-bottom: 1.5rem;
        }
        
        .block-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        
        .btn-confirm-block {
            background: linear-gradient(135deg, var(--warning-orange), #e8590c);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-confirm-block:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(253, 126, 20, 0.3);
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
            <i class="bi bi-people-fill me-2"></i>Data User
            <small class="text-muted fs-6 ms-2">Kelola informasi user perpustakaan</small>
        </h3>
        <div class="d-flex align-items-center gap-3 no-print">
            <div class="search-container">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control" placeholder="Cari user..." id="searchInput" style="border-left: none;">
                </div>
            </div>
            <div class="stats-badge">
                <i class="bi bi-people-fill"></i>
                <span>{{ count($users) }} User</span>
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

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- TABLE -->
    <div class="card glass-effect">
        <div class="card-header">
            <span class="fw-bold fs-5">
                <i class="bi bi-table me-2"></i>Daftar User Perpustakaan
            </span>
        </div>
        <div class="card-body p-0">
            @if(count($users) > 0)
            <table class="table table-hover mb-0" id="userTable">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="30%">Nama</th>
                        <th width="30%">Email</th>
                        <th width="15%">Status</th>
                        <th width="20%" class="no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="fw-bold">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm rounded-circle d-flex align-items-center justify-content-center text-white me-3" style="width: 40px; height: 40px;">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $user->name }}</div>
                                    <small class="text-muted">User</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-envelope me-2 text-muted"></i>
                                {{ $user->email }}
                            </div>
                        </td>
                        <td>
                            @if($user->is_active)
                                <span class="status-badge active">
                                    <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i>
                                    Aktif
                                </span>
                            @else
                                <span class="status-badge blocked">
                                    <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i>
                                    Diblokir
                                </span>
                            @endif
                        </td>
                        <td class="action-buttons no-print">
                            @if($user->is_active)
                                <form action="{{ route('admin.user.block', $user->id) }}" method="POST" class="d-inline" id="blockForm-{{ $user->id }}">
                                    @csrf
                                    @method('PUT')
                                    <button type="button" class="btn btn-sm btn-warning text-white" onclick="showBlockModal({{ $user->id }}, '{{ $user->name }}')" title="Blokir">
                                        <i class="bi bi-lock-fill"></i> Blokir
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.user.unblock', $user->id) }}" method="POST" class="d-inline" id="unblockForm-{{ $user->id }}">
                                    @csrf
                                    @method('PUT')
                                    <button type="button" class="btn btn-sm btn-success text-white" onclick="confirmUnblock({{ $user->id }}, '{{ $user->name }}')" title="Buka Blokir">
                                        <i class="bi bi-unlock-fill"></i> Buka
                                    </button>
                                </form>
                            @endif
                            
                            <button type="button" class="btn btn-sm btn-danger" onclick="showDeleteModal({{ $user->id }}, '{{ $user->name }}')" title="Hapus">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h4 class="fw-bold">Belum ada data user</h4>
                <p class="text-muted">Tidak ada user yang terdaftar saat ini</p>
            </div>
            @endif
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
        <div class="success-message" id="successMessage">Operasi berhasil dilakukan.</div>
        <button class="success-button" onclick="closeSuccessModal()">OK</button>
    </div>
</div>

<!-- DELETE CONFIRMATION MODAL -->
<div class="delete-modal" id="deleteModal">
    <div class="delete-modal-content">
        <div class="delete-icon">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <div class="delete-title">Konfirmasi Hapus</div>
        <div class="delete-message">Apakah Anda yakin ingin menghapus data user <strong id="deleteUserName"></strong>?</div>
        <div class="delete-buttons">
            <button class="btn-cancel" onclick="closeDeleteModal()">Batal</button>
            <button class="btn-confirm-delete" id="confirmDeleteBtn">Hapus</button>
        </div>
    </div>
</div>

<!-- BLOCK CONFIRMATION MODAL -->
<div class="block-modal" id="blockModal">
    <div class="block-modal-content">
        <div class="block-icon">
            <i class="bi bi-lock-fill"></i>
        </div>
        <div class="block-title">Konfirmasi Blokir</div>
        <div class="block-message">Apakah Anda yakin ingin memblokir akun <strong id="blockUserName"></strong>?</div>
        <div class="block-buttons">
            <button class="btn-cancel" onclick="closeBlockModal()">Batal</button>
            <button class="btn-confirm-block" id="confirmBlockBtn">Blokir</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Mobile menu toggle
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        menu.classList.toggle('hidden');
    }

    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
            const email = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
            
            if (name.includes(searchValue) || email.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
    
    // Print Function
    function printTable() {
        window.print();
    }
    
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
        } else if (type === 'lock') {
            icon.innerHTML = '<i class="bi bi-lock-fill"></i>';
            icon.className = 'success-icon lock';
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
    
    // Block user function
    let userIdToBlock = null;
    
    function showBlockModal(userId, userName) {
        userIdToBlock = userId;
        document.getElementById('blockUserName').textContent = userName;
        document.getElementById('blockModal').style.display = 'flex';
    }
    
    function closeBlockModal() {
        document.getElementById('blockModal').style.display = 'none';
        userIdToBlock = null;
    }
    
    // Set up block confirmation button
    document.getElementById('confirmBlockBtn').addEventListener('click', function() {
        if (userIdToBlock) {
            // Submit the form
            document.getElementById(`blockForm-${userIdToBlock}`).submit();
            
            // Show success modal after a short delay
            setTimeout(() => {
                showSuccessModal('Akun Berhasil Diblokir!', `Akun telah berhasil diblokir.`, 'lock');
            }, 500);
        }
    });
    
    // Unblock user function
    function confirmUnblock(userId, userName) {
        // Submit the form
        document.getElementById(`unblockForm-${userId}`).submit();
        
        // Show success modal after a short delay
        setTimeout(() => {
            showSuccessModal('Akun Berhasil Dibuka!', `Akun ${userName} telah berhasil dibuka kembali.`, 'check');
        }, 500);
    }
    
    // Delete Modal Functions
    let userIdToDelete = null;
    
    function showDeleteModal(userId, userName) {
        userIdToDelete = userId;
        document.getElementById('deleteUserName').textContent = userName;
        document.getElementById('deleteModal').style.display = 'flex';
    }
    
    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
        userIdToDelete = null;
    }
    
    // Set up delete confirmation button
    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (userIdToDelete) {
            // Create a form and submit it
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/user/${userIdToDelete}`;
            
            // Add CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (csrfToken) {
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken.getAttribute('content');
                form.appendChild(csrfInput);
            }
            
            // Add method override for DELETE
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            form.appendChild(methodInput);
            
            // Submit the form
            document.body.appendChild(form);
            form.submit();
            
            // Show success modal after a short delay
            setTimeout(() => {
                showSuccessModal('User Berhasil Dihapus!', 'Data user telah berhasil dihapus dari sistem.', 'trash');
            }, 500);
        }
    });
    
    // Check for success message from session and show modal
    document.addEventListener('DOMContentLoaded', function() {
        // Check if there's a success message in the session
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
            const message = successAlert.querySelector('div').textContent;
            
            // Determine the type of operation based on the message
            let title, type;
            if (message.includes('diblokir')) {
                title = 'Akun Berhasil Diblokir!';
                type = 'lock';
            } else if (message.includes('dibuka') || message.includes('unblock')) {
                title = 'Akun Berhasil Dibuka!';
                type = 'check';
            } else if (message.includes('dihapus')) {
                title = 'User Berhasil Dihapus!';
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