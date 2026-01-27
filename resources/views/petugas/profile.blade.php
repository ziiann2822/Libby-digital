<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Petugas Panel</title>
    <!-- Menggunakan Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        // Konfigurasi warna Tailwind (opsional)
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0d6efd',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-user-circle mr-3 text-primary"></i>Profil Saya
                </h1>
                <div class="flex space-x-3">
                    <a href="{{ route('petugas.home') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Notifikasi Sukses -->
        @if (session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700">{{ session('success') }}</p>
                    </div>
                    <div class="ml-auto pl-3">
                        <div class="-mx-1.5 -my-1.5">
                            <button type="button" onclick="this.parentElement.parentElement.parentElement.parentElement.remove()" class="inline-flex bg-green-50 rounded-md p-1.5 text-green-500 hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-green-50 focus:ring-green-600">
                                <span class="sr-only">Dismiss</span>
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Card Profil Gabungan -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <!-- Bagian Atas: Foto Profil, Nama, dan Role -->
            <div class="bg-gray-50 px-6 py-8 sm:px-8 sm:py-12 text-center border-b border-gray-200">
                <div class="relative inline-block">
                    <img id="preview-profile-pic" src="{{ $user->foto_profil ? Storage::url($user->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&size=200&background=0d6efd&color=fff' }}" alt="Profile Picture" class="mx-auto h-32 w-32 rounded-full shadow-xl object-cover">
                    <label for="foto_profil_edit" class="absolute bottom-0 right-0 bg-primary text-white p-2 rounded-full cursor-pointer hover:bg-primary-dark transition-colors shadow-md">
                        <i class="fas fa-camera text-xs"></i>
                    </label>
                </div>
                <h3 class="mt-6 text-2xl font-bold text-gray-900">{{ $user->name }}</h3>
                <p class="mt-1 text-sm font-medium text-primary uppercase tracking-wide">{{ ucfirst($user->role) }}</p>
            </div>

            <!-- Bagian Bawah: Informasi Detail dan Form Edit -->
            <div class="px-6 py-6 sm:px-8 sm:py-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-lg font-semibold text-gray-900">Informasi Pribadi</h2>
                    <button id="toggle-edit-btn" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-full text-primary bg-primary-100 hover:bg-primary-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                        <i class="fas fa-edit mr-1"></i> Edit Profil
                    </button>
                </div>

                <!-- Tampilan Data (Mode View) -->
                <div id="profile-view">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Nama Lengkap</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $user->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Email</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $user->email }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Alamat</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $user->alamat ?? 'Belum diisi' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Nomor Telepon</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $user->nomor_telepon ?? 'Belum diisi' }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Form Edit (Mode Edit) -->
                <form action="{{ route('petugas.profile.update') }}" method="POST" enctype="multipart/form-data" id="profile-edit-form" class="space-y-6" style="display: none;">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required readonly disabled class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm cursor-not-allowed">
                            <p class="mt-1 text-xs text-gray-500">Email tidak dapat diubah.</p>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
                            <textarea id="alamat" name="alamat" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm">{{ old('alamat', $user->alamat) }}</textarea>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="nomor_telepon" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                            <input type="text" id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon', $user->nomor_telepon) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm">
                        </div>
                        
                        <!-- DIUBAH -->
                        <div class="sm:col-span-2">
                            <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                            <select id="role" name="role" required disabled readonly class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm cursor-not-allowed">
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="petugas" {{ old('role', $user->role) == 'petugas' ? 'selected' : '' }}>Petugas</option>
                                <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                            </select>
                            <p class="mt-1 text-xs text-gray-500">Role tidak dapat diubah.</p>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Foto Profil</label>
                            <div class="mt-1 flex items-center space-x-5">
                                <input type="file" id="foto_profil" name="foto_profil" accept="image/*" class="hidden">
                                <button type="button" onclick="document.getElementById('foto_profil').click()" class="px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                    Pilih File
                                </button>
                                @if ($user->foto_profil)
                                    <div class="flex items-center">
                                        <input type="checkbox" name="remove_foto_profil" id="remove_foto_profil" class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                                        <label for="remove_foto_profil" class="ml-2 block text-sm text-gray-900"> Hapus foto saat ini</label>
                                    </div>
                                @endif
                            </div>
                            <p class="mt-2 text-sm text-gray-500">Format: JPEG, PNG, JPG, GIF. Maksimal 2MB.</p>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                            <i class="fas fa-save mr-2"></i> Simpan Perubahan
                        </button>
                        <button type="button" id="cancel-edit-btn" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleEditBtn = document.getElementById('toggle-edit-btn');
        const cancelEditBtn = document.getElementById('cancel-edit-btn');
        const profileView = document.getElementById('profile-view');
        const profileEditForm = document.getElementById('profile-edit-form');
        const fileInput = document.getElementById('foto_profil');
        const previewImg = document.getElementById('preview-profile-pic');
        
        // Simpan nilai awal gambar untuk reset
        const originalImgSrc = previewImg.src;

        function enableEditMode() {
            profileView.style.display = 'none';
            profileEditForm.style.display = 'block';
            toggleEditBtn.style.display = 'none';
        }

        function disableEditMode() {
            profileView.style.display = 'block';
            profileEditForm.style.display = 'none';
            toggleEditBtn.style.display = 'inline-flex';
            // Reset form dan gambar saat batal
            profileEditForm.reset();
            previewImg.src = originalImgSrc;
        }

        toggleEditBtn.addEventListener('click', enableEditMode);
        cancelEditBtn.addEventListener('click', disableEditMode);

        // Fungsi untuk pratinjau gambar
        fileInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    });
</script>

</body>
</html>