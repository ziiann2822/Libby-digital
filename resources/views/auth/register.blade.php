<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register User - GoPerpus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .hover-scale {
            transition: transform 0.3s ease;
        }
        .hover-scale:hover {
            transform: scale(1.02);
        }
        /* Video background container */
        .video-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
        }
        .video-container video {
            position: absolute;
            top: 50%;
            left: 50%;
            min-width: 100%;
            min-height: 100%;
            width: auto;
            height: auto;
            transform: translateX(-50%) translateY(-50%);
            object-fit: cover;
        }
        /* Transparent Overlay */
        .video-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: transparent;
            z-index: 0;
        }
        /* Custom scrollbar for register card */
        .register-card {
            max-height: 90vh;
            overflow-y: auto;
        }
        /* Text shadow for better readability on video background */
        .text-on-video {
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }
        /* Semi-transparent background for text containers */
        .text-container {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(2px);
            border-radius: 12px;
            padding: 24px;
        }
    </style>
</head>
<body class="h-screen overflow-hidden">
    <div class="flex h-full">
        <!-- Left Side - App Description with Video Background -->
        <div class="hidden lg:flex lg:w-1/2 relative">
            <!-- Video Background -->
            <div class="video-container">
                <video autoplay muted loop playsinline>
                    <source src="{{ asset('assets/video.mp4') }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
            <!-- Transparent Overlay -->
            <div class="video-overlay"></div>
            
            <div class="relative z-10 flex flex-col justify-center items-center text-white p-12">
                <!-- Logo -->
                <div class="mb-8 hover-scale">
                    <img src="{{ asset('assets/logo.png') }}" 
                         alt="GoPerpus Logo" 
                         class="w-32 h-32 rounded-full object-cover border-4 border-white/30 shadow-2xl">
                </div>
                
                <!-- App Name -->
                <h1 class="text-5xl font-bold mb-4 text-on-video">
                    GoPerpus
                </h1>
                
                <!-- Tagline -->
                <p class="text-xl text-white/90 mb-8 text-center text-on-video">
                    Bergabunglah dengan Komunitas Pembaca Digital
                </p>
                
                <!-- Features with semi-transparent background -->
                <div class="text-container space-y-4 w-full max-w-md">
                    <div class="flex items-center space-x-3 hover-scale">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center backdrop-blur">
                            <i class="fas fa-user-plus text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-on-video">Daftar Gratis</h3>
                            <p class="text-sm text-white/80">Buat akun dalam beberapa langkah mudah</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 hover-scale">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center backdrop-blur">
                            <i class="fas fa-shield-alt text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-on-video">Aman & Terpercaya</h3>
                            <p class="text-sm text-white/80">Data Anda dilindungi dengan enkripsi</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 hover-scale">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center backdrop-blur">
                            <i class="fas fa-book-open text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-on-video">Akses Langsung</h3>
                            <p class="text-sm text-white/80">Jelajahi koleksi setelah mendaftar</p>
                        </div>
                    </div>
                </div>
                
                <!-- Footer Info -->
                <div class="absolute bottom-8 text-center">
                  
                </div>
            </div>
        </div>
        
        <!-- Right Side - Register Form -->
        <div class="w-full lg:w-1/2 bg-gray-50 flex items-center justify-center p-6">
            <div class="w-full max-w-md">
                <!-- Mobile Logo (Hidden on Desktop) -->
                <div class="lg:hidden text-center mb-6">
                    <img src="{{ asset('assets/logo.png') }}" 
                         alt="GoPerpus Logo" 
                         class="w-24 h-24 rounded-full object-cover mx-auto mb-4 border-4 border-blue-500 shadow-lg">
                    <h1 class="text-3xl font-bold text-gray-800">GoPerpus</h1>
                </div>
                
                <!-- Register Card -->
                <div class="glass-effect rounded-2xl shadow-2xl p-6 hover-scale register-card">
                    <!-- Header -->
                    <div class="text-center mb-5">
                        <h2 class="text-2xl font-bold text-gray-800 mb-2">Buat Akun Baru</h2>
                        <p class="text-gray-600">Daftar untuk mengakses perpustakaan digital</p>
                    </div>
                    
                    <!-- Error Message -->
                    @if ($errors->any())
                        <div class="mb-5 p-3 bg-red-50 border border-red-200 rounded-lg flex items-center space-x-3">
                            <i class="fas fa-exclamation-circle text-red-500"></i>
                            <p class="text-red-700 text-sm font-medium">{{ $errors->first() }}</p>
                        </div>
                    @endif
                    
                    <!-- Register Form (Fungsi Tetap Sama) -->
                    <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
                        @csrf
                        
                        <!-- Name Field -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-user mr-2 text-blue-500"></i>Nama
                            </label>
                            <input type="text" 
                                   id="name"
                                   name="name" 
                                   class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                   placeholder="Masukkan nama lengkap"
                                   required>
                        </div>
                        
                        <!-- Email Field -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-envelope mr-2 text-blue-500"></i>Email
                            </label>
                            <input type="email" 
                                   id="email"
                                   name="email" 
                                   class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                   placeholder="nama@email.com"
                                   required>
                        </div>
                        
                        <!-- Alamat Field (BARU) -->
                        <div>
                            <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-home mr-2 text-blue-500"></i>Alamat
                            </label>
                            <input type="text" 
                                   id="alamat"
                                   name="alamat" 
                                   class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                   placeholder="Masukkan alamat lengkap"
                                   required>
                        </div>
                        
                        <!-- Nomor Telepon Field (BARU) -->
                        <div>
                            <label for="nomor_telepon" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-phone mr-2 text-blue-500"></i>Nomor Telepon
                            </label>
                            <input type="tel" 
                                   id="nomor_telepon"
                                   name="nomor_telepon" 
                                   class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                   placeholder="08xxxxxxxxxx"
                                   required>
                        </div>
                        
                        <!-- Password Field -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-lock mr-2 text-blue-500"></i>Password
                            </label>
                            <div class="relative">
                                <input type="password" 
                                       id="password"
                                       name="password" 
                                       class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                       placeholder="Buat password"
                                       required>
                                <button type="button" 
                                        onclick="togglePassword('password')"
                                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                    <i id="passwordEye" class="fas fa-eye text-sm"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Password Confirmation Field -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-lock mr-2 text-blue-500"></i>Konfirmasi Password
                            </label>
                            <div class="relative">
                                <input type="password" 
                                       id="password_confirmation"
                                       name="password_confirmation" 
                                       class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                       placeholder="Ulangi password"
                                       required>
                                <button type="button" 
                                        onclick="togglePassword('password_confirmation')"
                                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                    <i id="passwordConfirmationEye" class="fas fa-eye text-sm"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Terms & Conditions -->
                        <div class="flex items-center">
                            <input type="checkbox" id="terms" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" required>
                            <label for="terms" class="ml-2 text-sm text-gray-600">
                                Saya setuju dengan <a href="#" class="text-blue-600 hover:text-blue-800">Syarat & Ketentuan</a>
                            </label>
                        </div>
                        
                        <!-- Register Button -->
                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white py-2 rounded-lg font-medium text-sm hover:from-green-700 hover:to-emerald-700 transform hover:scale-[1.02] transition duration-200 shadow-lg">
                            <i class="fas fa-user-plus mr-2"></i>
                            Register
                        </button>
                    </form>
                    
                    <!-- Divider -->
                    <div class="relative my-4">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-4 bg-gray-50 text-gray-500">atau</span>
                        </div>
                    </div>
                    
                    <!-- Login Button -->
                    <div class="text-center">
                        <p class="text-gray-600 text-sm mb-2">Sudah punya akun?</p>
                        <a href="{{ route('login') }}" 
                           class="inline-flex items-center justify-center w-full px-4 py-2 border-2 border-blue-600 text-blue-600 rounded-lg font-medium text-sm hover:bg-blue-50 transform hover:scale-[1.02] transition duration-200">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Login
                        </a>
                    </div>
                </div>
                
                <!-- Footer Links -->
                <div class="mt-5 text-center space-x-4">
                    <a href="#" class="text-xs text-gray-500 hover:text-gray-700 transition duration-200">
                        Kebijakan Privasi
                    </a>
                    <span class="text-gray-400">•</span>
                    <a href="#" class="text-xs text-gray-500 hover:text-gray-700 transition duration-200">
                        Syarat & Ketentuan
                    </a>
                    <span class="text-gray-400">•</span>
                    <a href="#" class="text-xs text-gray-500 hover:text-gray-700 transition duration-200">
                        Bantuan
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Toggle password visibility for both password fields
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            let eyeIcon;
            
            if (fieldId === 'password') {
                eyeIcon = document.getElementById('passwordEye');
            } else {
                eyeIcon = document.getElementById('passwordConfirmationEye');
            }
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
        
        // Add animation on page load
        document.addEventListener('DOMContentLoaded', function() {
            const elements = document.querySelectorAll('.hover-scale');
            elements.forEach((el, index) => {
                setTimeout(() => {
                    el.style.opacity = '0';
                    el.style.transform = 'translateY(20px)';
                    el.style.transition = 'all 0.5s ease';
                    
                    setTimeout(() => {
                        el.style.opacity = '1';
                        el.style.transform = 'translateY(0)';
                    }, 100);
                }, index * 100);
            });
        });
    </script>
</body>
</html>