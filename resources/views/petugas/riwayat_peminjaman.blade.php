<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Peminjaman User</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Custom animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 50;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s ease-out;
        }
        
        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            animation: slideIn 0.3s ease-out;
        }
        
        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        /* Print styles */
        @media print {
            body * {
                visibility: hidden;
            }
            #printArea, #printArea * {
                visibility: visible;
            }
            #printArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
        
        /* Success notification styles */
        .notification {
            display: none;
            position: fixed;
            z-index: 100;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.6);
            animation: fadeIn 0.3s ease-out;
        }
        
        .notification.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .notification-content {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            width: 90%;
            max-width: 400px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            animation: bounceIn 0.5s ease-out;
        }
        
        @keyframes bounceIn {
            0% { transform: scale(0.8); opacity: 0; }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); opacity: 1; }
        }
        
        .notification-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .success-icon {
            color: #10b981;
        }
        
        .error-icon {
            color: #ef4444;
        }
        
        .sent-icon {
            color: #3b82f6;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-white min-h-screen p-6">

<!-- ================= HEADER ================= -->
<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6 mb-6 fade-in">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="bg-blue-600 p-3 rounded-lg">
                    <i class="fas fa-history text-white text-xl"></i>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">Riwayat Peminjaman User</h1>
            </div>
            
            <div class="flex space-x-3">
                <button onclick="printTable()" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-all duration-300 flex items-center space-x-2 no-print">
                    <i class="fas fa-print"></i>
                    <span>Cetak Data</span>
                </button>
                
                <a href="{{ route('petugas.home') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-all duration-300 flex items-center space-x-2 no-print">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Dashboard</span>
                </a>
            </div>
        </div>
    </div>

    <!-- ================= TABEL RIWAYAT ================= -->
    <div id="printArea" class="bg-white rounded-lg shadow-md overflow-hidden fade-in">
        <div class="bg-gradient-to-r from-blue-600 to-blue-500 p-4">
            <h2 class="text-white font-semibold text-lg">Data Peminjaman</h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-blue-50 border-b border-blue-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-blue-700 font-medium">No</th>
                        <th class="px-4 py-3 text-left text-blue-700 font-medium">Nama User</th>
                        <th class="px-4 py-3 text-left text-blue-700 font-medium">Nama Buku</th>
                        <th class="px-4 py-3 text-left text-blue-700 font-medium">Jumlah</th>
                        <th class="px-4 py-3 text-left text-blue-700 font-medium">Tanggal Pinjam</th>
                        <th class="px-4 py-3 text-left text-blue-700 font-medium">Tanggal Kembali</th>
                        <th class="px-4 py-3 text-left text-blue-700 font-medium">Status</th>
                        <th class="px-4 py-3 text-center text-blue-700 font-medium no-print">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($peminjaman as $item)
                    <tr class="border-b hover:bg-blue-50 transition-colors duration-200">
                        <td class="px-4 py-3 text-gray-700">{{ $loop->iteration }}</td>

                        <td class="px-4 py-3">
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-blue-600 text-xs"></i>
                                </div>
                                <span class="font-semibold text-gray-800">{{ $item->user->name }}</span>
                            </div>
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-book text-blue-600 text-xs"></i>
                                </div>
                                <span class="text-gray-800">{{ $item->category->name }}</span>
                            </div>
                        </td>

                        <td class="px-4 py-3 text-gray-700">{{ $item->jumlah }}</td>

                        <td class="px-4 py-3 text-gray-700">{{ $item->tanggal_pinjam }}</td>

                        <td class="px-4 py-3 text-gray-700">{{ $item->tanggal_kembali ?? '-' }}</td>

                        <!-- ================= STATUS ================= -->
                        <td class="px-4 py-3">
                            @if($item->status == 'menunggu')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-clock mr-1"></i>
                                    Menunggu Persetujuan
                                </span>
                            @elseif($item->status == 'dipinjam')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-book-open mr-1"></i>
                                    Dipinjam
                                </span>
                            @elseif($item->status == 'pengembalian')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                    <i class="fas fa-exchange-alt mr-1"></i>
                                    Pengembalian Diproses
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Dikembalikan
                                </span>
                            @endif
                        </td>

                        <!-- ================= AKSI PETUGAS ================= -->
                        <td class="px-4 py-3 text-center no-print">
                            @if($item->status == 'menunggu')
                                <button onclick="openModal({{ $item->id }}, '{{ $item->status }}', '{{ $item->user->name }}', '{{ $item->category->name }}')"
                                        class="bg-yellow-600 text-white px-3 py-1.5 rounded text-xs hover:bg-yellow-700 transition-all duration-200 flex items-center justify-center space-x-1 mx-auto">
                                    <i class="fas fa-gavel"></i>
                                    <span>Aksi Perizinan/Penolakan</span>
                                </button>
                            @elseif($item->status == 'pengembalian')
                                <button onclick="openModal({{ $item->id }}, '{{ $item->status }}', '{{ $item->user->name }}', '{{ $item->category->name }}')"
                                        class="bg-orange-600 text-white px-3 py-1.5 rounded text-xs hover:bg-orange-700 transition-all duration-200 flex items-center justify-center space-x-1 mx-auto">
                                    <i class="fas fa-exchange-alt"></i>
                                    <span>Aksi Pengembalian</span>
                                </button>
                            @elseif($item->status == 'dipinjam')
                                <button onclick="openModal({{ $item->id }}, '{{ $item->status }}', '{{ $item->user->name }}', '{{ $item->category->name }}')"
                                        class="bg-red-600 text-white px-3 py-1.5 rounded text-xs hover:bg-red-700 transition-all duration-200 flex items-center justify-center space-x-1 mx-auto">
                                    <i class="fas fa-bell"></i>
                                    <span>Kirim Pengingat</span>
                                </button>
                            @else
                                <button onclick="openModal({{ $item->id }}, '{{ $item->status }}', '{{ $item->user->name }}', '{{ $item->category->name }}')"
                                        class="bg-green-600 text-white px-3 py-1.5 rounded text-xs hover:bg-green-700 transition-all duration-200 flex items-center justify-center space-x-1 mx-auto">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Detail Selesai</span>
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-gray-500">
                            <div class="flex flex-col items-center space-y-3">
                                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-inbox text-blue-600 text-2xl"></i>
                                </div>
                                <p class="text-lg font-medium">Belum ada data peminjaman</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= MODAL ================= -->
<div id="actionModal" class="modal">
    <div class="modal-content bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-800">Aksi Peminjaman</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <div id="modalInfo" class="mb-4 p-3 bg-blue-50 rounded-lg">
            <p class="text-sm text-gray-700">
                <span class="font-semibold">User:</span> <span id="modalUserName"></span><br>
                <span class="font-semibold">Buku:</span> <span id="modalBookName"></span>
            </p>
        </div>
        
        <!-- Actions for 'menunggu' status -->
        <div id="menungguActions" class="hidden space-y-3">
            <form action="/petugas/peminjaman/setujui/{{ $item->id ?? '' }}" method="POST" id="setujuiForm" onsubmit="handleFormSubmit(event, 'setujui')">
                @csrf
                @method('PUT')
                <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition-all duration-200 flex items-center justify-center space-x-2">
                    <i class="fas fa-check"></i>
                    <span>Setujui Peminjaman</span>
                </button>
            </form>
            
            <form action="/petugas/peminjaman/tolak/{{ $item->id ?? '' }}" method="POST" id="tolakForm" onsubmit="handleFormSubmit(event, 'tolak')">
                @csrf
                @method('PUT')
                <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition-all duration-200 flex items-center justify-center space-x-2">
                    <i class="fas fa-times"></i>
                    <span>Tolak Peminjaman</span>
                </button>
            </form>
        </div>
        
        <!-- Actions for 'pengembalian' status -->
        <div id="pengembalianActions" class="hidden space-y-3">
            <form action="/petugas/pengembalian/terima/{{ $item->id ?? '' }}" method="POST" id="terimaForm" onsubmit="handleFormSubmit(event, 'terima')">
                @csrf
                @method('PUT')
                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition-all duration-200 flex items-center justify-center space-x-2">
                    <i class="fas fa-check"></i>
                    <span>Terima Pengembalian</span>
                </button>
            </form>
            
            <form action="/petugas/pengembalian/tolak/{{ $item->id ?? '' }}" method="POST" id="tolakPengembalianForm" onsubmit="handleFormSubmit(event, 'tolakPengembalian')">
                @csrf
                @method('PUT')
                <button type="submit" class="w-full bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition-all duration-200 flex items-center justify-center space-x-2">
                    <i class="fas fa-times"></i>
                    <span>Tolak Pengembalian</span>
                </button>
            </form>
        </div>
        
        <!-- Actions for 'dipinjam' status -->
        <div id="dipinjamActions" class="hidden">
            <form action="/petugas/pengingat/{{ $item->id ?? '' }}" method="POST" id="pengingatForm" onsubmit="handleFormSubmit(event, 'pengingat')">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pesan Pengingat</label>
                    <textarea name="pesan"
                        class="w-full border border-gray-300 rounded p-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Tulis pesan pengingat..."
                        required></textarea>
                </div>
                <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition-all duration-200 flex items-center justify-center space-x-2">
                    <i class="fas fa-bell"></i>
                    <span>Kirim Pengingat</span>
                </button>
            </form>
        </div>
        
        <!-- Actions for 'dikembalikan' status -->
        <div id="dikembalikanActions" class="hidden">
            <div class="text-center py-4 text-gray-500">
                <i class="fas fa-check-circle text-green-500 text-3xl mb-2"></i>
                <p>Peminjaman telah selesai</p>
            </div>
        </div>
    </div>
</div>

<!-- ================= NOTIFICATION MODALS ================= -->
<!-- Success Notification -->
<div id="successNotification" class="notification">
    <div class="notification-content">
        <i class="fas fa-check-circle notification-icon success-icon"></i>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Aksi Berhasil!</h3>
        <p id="successMessage" class="text-gray-600 mb-4"></p>
        <div class="bg-gray-50 rounded p-3 text-left">
            <p class="text-sm text-gray-700">
                <span class="font-semibold">Nama Peminjam:</span> <span id="notifUserName"></span><br>
                <span class="font-semibold">Judul Buku:</span> <span id="notifBookName"></span>
            </p>
        </div>
        <button onclick="closeNotification('success')" class="mt-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition-all duration-200">
            OK
        </button>
    </div>
</div>

<!-- Error Notification -->
<div id="errorNotification" class="notification">
    <div class="notification-content">
        <i class="fas fa-times-circle notification-icon error-icon"></i>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Aksi Ditolak!</h3>
        <p id="errorMessage" class="text-gray-600 mb-4"></p>
        <div class="bg-gray-50 rounded p-3 text-left">
            <p class="text-sm text-gray-700">
                <span class="font-semibold">Nama Peminjam:</span> <span id="notifErrorUserName"></span><br>
                <span class="font-semibold">Judul Buku:</span> <span id="notifErrorBookName"></span>
            </p>
        </div>
        <button onclick="closeNotification('error')" class="mt-4 bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition-all duration-200">
            OK
        </button>
    </div>
</div>

<!-- Message Sent Notification -->
<div id="sentNotification" class="notification">
    <div class="notification-content">
        <i class="fas fa-paper-plane notification-icon sent-icon"></i>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Pesan Terkirim!</h3>
        <p id="sentMessage" class="text-gray-600 mb-4">Pengingat telah berhasil dikirim kepada peminjam</p>
        <div class="bg-gray-50 rounded p-3 text-left">
            <p class="text-sm text-gray-700">
                <span class="font-semibold">Nama Peminjam:</span> <span id="notifSentUserName"></span><br>
                <span class="font-semibold">Judul Buku:</span> <span id="notifSentBookName"></span>
            </p>
        </div>
        <button onclick="closeNotification('sent')" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition-all duration-200">
            OK
        </button>
    </div>
</div>

<script>
    let currentItemId = null;
    let currentUserName = null;
    let currentBookName = null;
    
    function openModal(itemId, status, userName, bookName) {
        currentItemId = itemId;
        currentUserName = userName;
        currentBookName = bookName;
        const modal = document.getElementById('actionModal');
        
        // Set user and book info
        document.getElementById('modalUserName').textContent = userName;
        document.getElementById('modalBookName').textContent = bookName;
        
        // Hide all action sections
        document.getElementById('menungguActions').classList.add('hidden');
        document.getElementById('pengembalianActions').classList.add('hidden');
        document.getElementById('dipinjamActions').classList.add('hidden');
        document.getElementById('dikembalikanActions').classList.add('hidden');
        
        // Show appropriate action section based on status
        if (status === 'menunggu') {
            document.getElementById('menungguActions').classList.remove('hidden');
            document.getElementById('setujuiForm').action = `/petugas/peminjaman/setujui/${itemId}`;
            document.getElementById('tolakForm').action = `/petugas/peminjaman/tolak/${itemId}`;
        } else if (status === 'pengembalian') {
            document.getElementById('pengembalianActions').classList.remove('hidden');
            document.getElementById('terimaForm').action = `/petugas/pengembalian/terima/${itemId}`;
            document.getElementById('tolakPengembalianForm').action = `/petugas/pengembalian/tolak/${itemId}`;
        } else if (status === 'dipinjam') {
            document.getElementById('dipinjamActions').classList.remove('hidden');
            document.getElementById('pengingatForm').action = `/petugas/pengingat/${itemId}`;
        } else {
            document.getElementById('dikembalikanActions').classList.remove('hidden');
        }
        
        modal.classList.add('show');
    }
    
    function closeModal() {
        const modal = document.getElementById('actionModal');
        modal.classList.remove('show');
        
        // Reset form
        document.getElementById('pengingatForm').reset();
    }
    
    function handleFormSubmit(event, action) {
        event.preventDefault();
        const form = event.target;
        
        // Set notification data
        if (action === 'setujui') {
            document.getElementById('successMessage').textContent = 'Peminjaman telah disetujui';
            document.getElementById('notifUserName').textContent = currentUserName;
            document.getElementById('notifBookName').textContent = currentBookName;
            showNotification('success');
        } else if (action === 'tolak') {
            document.getElementById('errorMessage').textContent = 'Peminjaman telah ditolak';
            document.getElementById('notifErrorUserName').textContent = currentUserName;
            document.getElementById('notifErrorBookName').textContent = currentBookName;
            showNotification('error');
        } else if (action === 'terima') {
            document.getElementById('successMessage').textContent = 'Pengembalian telah diterima';
            document.getElementById('notifUserName').textContent = currentUserName;
            document.getElementById('notifBookName').textContent = currentBookName;
            showNotification('success');
        } else if (action === 'tolakPengembalian') {
            document.getElementById('errorMessage').textContent = 'Pengembalian telah ditolak';
            document.getElementById('notifErrorUserName').textContent = currentUserName;
            document.getElementById('notifErrorBookName').textContent = currentBookName;
            showNotification('error');
        } else if (action === 'pengingat') {
            document.getElementById('notifSentUserName').textContent = currentUserName;
            document.getElementById('notifSentBookName').textContent = currentBookName;
            showNotification('sent');
        }
        
        // Submit the form to maintain original functionality
        form.submit();
    }
    
    function showNotification(type) {
        if (type === 'success') {
            document.getElementById('successNotification').classList.add('show');
        } else if (type === 'error') {
            document.getElementById('errorNotification').classList.add('show');
        } else if (type === 'sent') {
            document.getElementById('sentNotification').classList.add('show');
        }
    }
    
    function closeNotification(type) {
        if (type === 'success') {
            document.getElementById('successNotification').classList.remove('show');
        } else if (type === 'error') {
            document.getElementById('errorNotification').classList.remove('show');
        } else if (type === 'sent') {
            document.getElementById('sentNotification').classList.remove('show');
        }
        
        // Reload page to reflect changes
        window.location.reload();
    }
    
    // Print function
    function printTable() {
        window.print();
    }
    
    // Close modal when clicking outside of it
    window.onclick = function(event) {
        const modal = document.getElementById('actionModal');
        if (event.target === modal) {
            closeModal();
        }
        
        // Close notifications when clicking outside
        const notifications = ['successNotification', 'errorNotification', 'sentNotification'];
        notifications.forEach(id => {
            const notif = document.getElementById(id);
            if (event.target === notif) {
                notif.classList.remove('show');
                window.location.reload();
            }
        });
    }
</script>

</body>
</html>