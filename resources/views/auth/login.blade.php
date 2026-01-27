<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GoPerpus</title>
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
        /* Removed overlay for video - now fully transparent */
        .video-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: transparent;
            z-index: 0;
        }
        /* Custom scrollbar for login card */
        .login-card {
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
        
        <!-- TAMBAHKAN CSS UNTUK CHAT AI DI SINI -->
        /* Style untuk pesan di chat */
        .chat-message {
            padding: 10px 15px;
            border-radius: 18px;
            margin-bottom: 10px;
            max-width: 80%;
            line-height: 1.4;
            word-wrap: break-word;
        }
        .user-message {
            background-color: #007bff;
            color: white;
            margin-left: auto;
            text-align: right;
        }
        .ai-message {
            background-color: #f1f1f1;
            color: #333;
        }
        .thinking-indicator span {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #999;
            margin: 0 2px;
            animation: thinking 1.4s infinite ease-in-out both;
        }
        .thinking-indicator span:nth-child(1) { animation-delay: -0.32s; }
        .thinking-indicator span:nth-child(2) { animation-delay: -0.16s; }
        @keyframes thinking {
            0%, 80%, 100% {
                transform: scale(0);
                opacity: 0.5;
            }
            40% {
                transform: scale(1);
                opacity: 1;
            }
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
                    Sistem Perpustakaan Digital Modern
                </p>
                
                <!-- Features with semi-transparent background -->
                <div class="text-container space-y-4 w-full max-w-md">
                    <div class="flex items-center space-x-3 hover-scale">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center backdrop-blur">
                            <i class="fas fa-book text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-on-video">Koleksi Lengkap</h3>
                            <p class="text-sm text-white/80">Akses ribuan buku digital dan fisik</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 hover-scale">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center backdrop-blur">
                            <i class="fas fa-laptop text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-on-video">Akses 24/7</h3>
                            <p class="text-sm text-white/80">Pinjam buku kapan saja, di mana saja</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 hover-scale">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center backdrop-blur">
                            <i class="fas fa-users text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-on-video">Komunitas Pembaca</h3>
                            <p class="text-sm text-white/80">Terhubung dengan pecinta buku lainnya</p>
                        </div>
                    </div>
                </div>
                
                <!-- Footer Info -->
                <div class="absolute bottom-8 text-center">
                 
                </div>
            </div>
        </div>
        
        <!-- Right Side - Login Form -->
        <div class="w-full lg:w-1/2 bg-gray-50 flex items-center justify-center p-6">
            <div class="w-full max-w-md">
                <!-- Mobile Logo (Hidden on Desktop) -->
                <div class="lg:hidden text-center mb-6">
                    <img src="{{ asset('assets/logo.png') }}" 
                         alt="GoPerpus Logo" 
                         class="w-24 h-24 rounded-full object-cover mx-auto mb-4 border-4 border-blue-500 shadow-lg">
                    <h1 class="text-3xl font-bold text-gray-800">GoPerpus</h1>
                </div>
                
                <!-- Login Card with Better Centering and Reduced Padding -->
                <div class="glass-effect rounded-2xl shadow-2xl p-6 hover-scale login-card">
                    <!-- Header with Reduced Margin -->
                    <div class="text-center mb-5">
                        <h2 class="text-2xl font-bold text-gray-800 mb-2">Selamat Datang Kembali</h2>
                        <p class="text-gray-600">Masuk ke akun perpustakaan Anda</p>
                    </div>
                    
                    <!-- Error Message -->
                    @if (session('error'))
                        <div class="mb-5 p-3 bg-red-50 border border-red-200 rounded-lg flex items-center space-x-3">
                            <i class="fas fa-exclamation-circle text-red-500"></i>
                            <p class="text-red-700 text-sm font-medium">{{ session('error') }}</p>
                        </div>
                    @endif
                    
                    <!-- Login Form with Reduced Spacing -->
                    <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
                        @csrf
                        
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
                                       placeholder="Masukkan password"
                                       required>
                                <button type="button" 
                                        onclick="togglePassword()"
                                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                    <i id="eyeIcon" class="fas fa-eye text-sm"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Remember Me & Forgot Password -->
                        <div class="flex items-center justify-between">
                            <label class="flex items-center">
                                <input type="checkbox" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                            </label>
                            <a href="#" class="text-sm text-blue-600 hover:text-blue-800 transition duration-200">
                               
                            </a>
                        </div>
                        
                        <!-- Login Button -->
                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-2 rounded-lg font-medium text-sm hover:from-blue-700 hover:to-indigo-700 transform hover:scale-[1.02] transition duration-200 shadow-lg">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Masuk
                        </button>
                    </form>
                    
                    <!-- Divider with Reduced Margin -->
                    <div class="relative my-4">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-4 bg-gray-50 text-gray-500">atau</span>
                        </div>
                    </div>
                    
                    <!-- Register Button -->
                    <div class="text-center">
                        <p class="text-gray-600 text-sm mb-2">Belum punya akun?</p>
                        <a href="{{ route('register') }}" 
                           class="inline-flex items-center justify-center w-full px-4 py-2 border-2 border-blue-600 text-blue-600 rounded-lg font-medium text-sm hover:bg-blue-50 transform hover:scale-[1.02] transition duration-200">
                            <i class="fas fa-user-plus mr-2"></i>
                            Daftar Sekarang
                        </a>
                    </div>
                </div>
                
                <!-- Footer Links with Reduced Margin -->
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
                    <!-- TAMBAHKAN TOMBOL TANYA AI DI SINI -->
                    <span class="text-gray-400">•</span>
                    <a href="#" onclick="openAiModal(); return false;" class="text-xs text-purple-600 hover:text-purple-800 transition duration-200 font-semibold">
                        <i class="fas fa-robot mr-1"></i> Tanya AI
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL AI -->
    <div id="aiModal" style="display: none;" class="fixed inset-0 bg-gray-900 bg-opacity-75 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl h-3/4 flex flex-col">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-4 border-b">
                <h3 class="text-xl font-semibold text-gray-800">
                    <i class="fas fa-robot mr-2 text-purple-600"></i>Asisten GoPerpus
                </h3>
                <button onclick="closeAiModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <!-- Chat Messages -->
            <div id="chatMessages" class="flex-1 overflow-y-auto p-4 space-y-3">
                <div class="chat-message ai-message">
                    Halo! Saya adalah asisten virtual GoPerpus. Ada yang bisa saya bantu? Coba tanya "bagaimana cara memakai aplikasi ini".
                </div>
            </div>
            
            <!-- Chat Input -->
            <div class="p-4 border-t">
                <div class="flex items-center space-x-2">
                    <textarea id="userInput" class="flex-1 border border-gray-300 rounded-lg px-3 py-2 resize-none" rows="2" placeholder="Ketik pertanyaan Anda..."></textarea>
                    <button onclick="sendAiMessage()" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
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

        <!-- TAMBAHKAN JAVASCRIPT UNTUK LOGIKA AI DI SINI -->
        function openAiModal() {
            document.getElementById('aiModal').style.display = 'flex';
        }

        function closeAiModal() {
            document.getElementById('aiModal').style.display = 'none';
        }

        function addMessage(message, sender) {
            const chatMessages = document.getElementById('chatMessages');
            const messageClass = sender === 'user' ? 'user-message' : 'ai-message';
            const messageDiv = document.createElement('div');
            messageDiv.classList.add('chat-message', messageClass);
            messageDiv.textContent = message;
            chatMessages.appendChild(messageDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
        
        function showThinkingIndicator() {
            const chatMessages = document.getElementById('chatMessages');
            const thinkingDiv = document.createElement('div');
            thinkingDiv.id = 'thinkingIndicator';
            thinkingDiv.classList.add('chat-message', 'ai-message', 'thinking-indicator');
            thinkingDiv.innerHTML = '<span></span><span></span><span></span>';
            chatMessages.appendChild(thinkingDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        function removeThinkingIndicator() {
            const indicator = document.getElementById('thinkingIndicator');
            if (indicator) {
                indicator.remove();
            }
        }

        function getAiResponse(userMessage) {
            const lowerMessage = userMessage.toLowerCase();
            if (lowerMessage.includes('halo') || lowerMessage.includes('hai')) {
                return "Halo juga! Senang bisa membantu Anda. Ada yang ingin Anda tanyakan tentang GoPerpus?";
            } 
            if (lowerMessage.includes('cara memakai') || lowerMessage.includes('cara menggunakan')) {
                return "Tentu, ini panduan singkatnya:\n\n1. **Login**: Gunakan email dan password yang terdaftar.\n2. **Jelajahi Koleksi**: Di dashboard, Anda bisa melihat daftar buku yang tersedia. Klik buku untuk detailnya.\n3. **Pinjam Buku**: Di halaman detail buku, isi jumlah dan tanggal pengembalian, lalu klik 'Pinjam Buku'.\n4. **Tunggu Persetujuan**: Petugas akan menyetujui atau menolak permintaan Anda.\n5. **Riwayat Peminjaman**: Lihat status semua peminjaman Anda di menu 'Riwayat Peminjaman'.\n\nSemoga membantu!";
            }
            return "Maaf, saya hanya bisa menjawab pertanyaan seputar 'halo' dan 'bagaimana cara memakai aplikasi ini' untuk saat ini.";
        }

        function sendAiMessage() {
            const userInput = document.getElementById('userInput');
            const message = userInput.value.trim();
            if (message === '') return;

            addMessage(message, 'user');
            userInput.value = '';
            
            showThinkingIndicator();

            setTimeout(() => {
                removeThinkingIndicator();
                const response = getAiResponse(message);
                addMessage(response, 'ai');
            }, 1000 + Math.random() * 1000); // Simulasi delay 1-2 detik
        }

        // Allow sending message with Enter key
        document.getElementById('userInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendAiMessage();
            }
        });
    </script>
</body>
</html>