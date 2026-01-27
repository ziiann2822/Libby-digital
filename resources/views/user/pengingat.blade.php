<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Goperpus | Pengingat Peminjaman</title>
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
        .notification-card {
            transition: all 0.3s ease;
        }
        .notification-card:hover {
            transform: translateY(-2px);
        }
        .notification-card.read {
            opacity: 0.7;
            background-color: #f9fafb;
        }
        .notification-card.read .bg-red-100 {
            background-color: #e5e7eb !important;
        }
        .notification-card.read .text-red-600 {
            color: #6b7280 !important;
        }
        .notification-card.read .text-red-800 {
            color: #6b7280 !important;
        }
        .notification-card.read .border-red-500 {
            border-color: #d1d5db !important;
        }
        .fade-out {
            animation: fadeOut 0.5s ease-out;
        }
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0.7; }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto py-10 px-4">
        <!-- Header Section -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <div class="flex items-center mb-4">
                <div class="bg-primary text-white rounded-full w-12 h-12 flex items-center justify-center mr-4">
                    <i class="fas fa-bell text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Pengingat Peminjaman</h1>
                    <p class="text-sm text-gray-500">Notifikasi dari petugas terkait peminjaman buku</p>
                </div>
            </div>
            
            <!-- Stats Card -->
            <div class="bg-gradient-to-r from-orange-50 to-red-50 rounded-lg p-4 border border-orange-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-orange-500 mr-2"></i>
                        <span class="text-sm font-medium text-gray-700">Total Pengingat:</span>
                        <span class="ml-2 font-bold text-orange-600" id="totalCount">{{ $pengingat->count() }}</span>
                        <span class="ml-4 text-sm text-gray-500">|</span>
                        <span class="ml-4 text-sm font-medium text-gray-700">Belum dibaca:</span>
                        <span class="ml-2 font-bold text-red-600" id="unreadCount">{{ $pengingat->count() }}</span>
                    </div>
                    <div class="text-xs text-gray-500">
                        <i class="fas fa-clock mr-1"></i>
                        Terakhir diperbarui: {{ now()->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- List Pengingat -->
        @if ($pengingat->count())
            <div class="space-y-4" id="notificationsList">
                @foreach ($pengingat as $item)
                    <div class="notification-card bg-white rounded-xl shadow-md overflow-hidden border-l-4 border-red-500" 
                         data-id="{{ $item->id }}" id="notification-{{ $item->id }}">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex items-start">
                                    <div class="bg-red-100 text-red-600 rounded-full w-10 h-10 flex items-center justify-center mr-3 flex-shrink-0 status-icon">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                    <div>
                                        <h2 class="font-semibold text-gray-800 text-lg">Pengingat dari Petugas</h2>
                                        <p class="text-sm text-gray-500 mt-1 flex items-center">
                                            <i class="far fa-calendar-alt mr-1"></i>
                                            <span>Tanggal: </span>
                                            <span class="font-medium text-gray-700 ml-1">
                                                {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y H:i') }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 status-badge">
                                    <i class="fas fa-flag mr-1"></i>
                                    Penting
                                </span>
                            </div>

                            <div class="bg-gray-50 rounded-lg p-4 mb-4">
                                <p class="text-gray-700 leading-relaxed">
                                    {{ $item->pesan }}
                                </p>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-500 flex items-center">
                                    <i class="fas fa-hashtag mr-1"></i>
                                    <span>ID Peminjaman:</span>
                                    <span class="font-medium text-gray-700 ml-1">#{{ $item->peminjaman_id }}</span>
                                </div>
                                <button onclick="markAsRead({{ $item->id }})" 
                                        class="mark-read-btn text-xs text-primary hover:text-primary-dark font-medium transition-colors duration-200"
                                        id="btn-{{ $item->id }}">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Tandai sudah dibaca
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <div class="max-w-sm mx-auto">
                    <div class="bg-gray-100 text-gray-400 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-bell-slash text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-700 mb-2">Tidak Ada Pengingat</h3>
                    <p class="text-sm text-gray-500">Anda tidak memiliki pengingat peminjaman untuk saat ini</p>
                </div>
            </div>
        @endif

        <!-- Tombol Kembali -->
        <div class="mt-8 flex justify-between items-center">
            <a href="{{ route('user.riwayat') }}"
               class="inline-flex items-center px-6 py-3 bg-gray-700 hover:bg-gray-800 text-white font-medium rounded-lg transition-all duration-200 transform hover:scale-105 shadow-md">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Riwayat Peminjaman
            </a>
            
            @if ($pengingat->count())
                <button onclick="markAllAsRead()" 
                        id="markAllBtn"
                        class="text-sm text-primary hover:text-primary-dark font-medium transition-colors duration-200">
                    <i class="fas fa-check-double mr-1"></i>
                    Tandai semua sudah dibaca
                </button>
            @endif
        </div>
    </div>

    <!-- Success Notification -->
    <div id="successNotification" 
         class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300 z-50">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <span id="notificationText">Berhasil ditandai sebagai sudah dibaca</span>
        </div>
    </div>

    <script>
        // Initialize read status from localStorage
        let readNotifications = JSON.parse(localStorage.getItem('readNotifications') || '[]');
        
        // Apply read status on page load
        document.addEventListener('DOMContentLoaded', function() {
            readNotifications.forEach(id => {
                applyReadStatus(id);
            });
            updateCounts();
        });

        // Function to mark a notification as read
        function markAsRead(id) {
            const card = document.getElementById(`notification-${id}`);
            const button = document.getElementById(`btn-${id}`);
            
            if (card && !readNotifications.includes(id)) {
                // Add to read notifications array
                readNotifications.push(id);
                localStorage.setItem('readNotifications', JSON.stringify(readNotifications));
                
                // Apply visual changes
                card.classList.add('fade-out');
                setTimeout(() => {
                    applyReadStatus(id);
                    updateCounts();
                }, 500);
                
                // Show success notification
                showNotification('Pengingat berhasil ditandai sebagai sudah dibaca');
            }
        }
        
        // Function to mark all notifications as read
        function markAllAsRead() {
            const cards = document.querySelectorAll('.notification-card:not(.read)');
            const newReadIds = [];
            
            cards.forEach(card => {
                const id = parseInt(card.dataset.id);
                if (!readNotifications.includes(id)) {
                    newReadIds.push(id);
                }
            });
            
            if (newReadIds.length > 0) {
                // Add all new IDs to read notifications
                readNotifications = [...readNotifications, ...newReadIds];
                localStorage.setItem('readNotifications', JSON.stringify(readNotifications));
                
                // Apply visual changes with staggered animation
                cards.forEach((card, index) => {
                    setTimeout(() => {
                        card.classList.add('fade-out');
                        setTimeout(() => {
                            applyReadStatus(parseInt(card.dataset.id));
                        }, 500);
                    }, index * 100);
                });
                
                // Update counts after all animations
                setTimeout(() => {
                    updateCounts();
                }, cards.length * 100 + 500);
                
                // Show success notification
                showNotification(`${newReadIds.length} pengingat berhasil ditandai sebagai sudah dibaca`);
            }
        }
        
        // Function to apply read status to a card
        function applyReadStatus(id) {
            const card = document.getElementById(`notification-${id}`);
            const button = document.getElementById(`btn-${id}`);
            
            if (card) {
                card.classList.add('read');
                // Change icon
                const icon = card.querySelector('.status-icon i');
                if (icon) {
                    icon.className = 'fas fa-check';
                }
                // Change badge
                const badge = card.querySelector('.status-badge');
                if (badge) {
                    badge.innerHTML = '<i class="fas fa-check mr-1"></i>Sudah Dibaca';
                    badge.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600';
                }
            }
            
            if (button) {
                button.innerHTML = '<i class="fas fa-check mr-1"></i>Sudah Dibaca';
                button.disabled = true;
                button.className = 'text-xs text-gray-400 font-medium cursor-not-allowed';
            }
        }
        
        // Function to update counts
        function updateCounts() {
            const totalCards = document.querySelectorAll('.notification-card').length;
            const unreadCards = document.querySelectorAll('.notification-card:not(.read)').length;
            
            const totalCountEl = document.getElementById('totalCount');
            const unreadCountEl = document.getElementById('unreadCount');
            
            if (totalCountEl) totalCountEl.textContent = totalCards;
            if (unreadCountEl) unreadCountEl.textContent = unreadCards;
            
            // Hide/show "mark all as read" button
            const markAllBtn = document.getElementById('markAllBtn');
            if (markAllBtn) {
                if (unreadCards === 0) {
                    markAllBtn.style.display = 'none';
                } else {
                    markAllBtn.style.display = 'inline-flex';
                }
            }
        }
        
        // Function to show notification
        function showNotification(message) {
            const notification = document.getElementById('successNotification');
            const notificationText = document.getElementById('notificationText');
            
            notificationText.textContent = message;
            notification.classList.remove('translate-x-full');
            
            setTimeout(() => {
                notification.classList.add('translate-x-full');
            }, 3000);
        }
    </script>
</body>
</html>