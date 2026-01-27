<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kirim Pengingat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-xl font-bold mb-4">Kirim Pengingat ke User</h1>

    <div class="mb-4 text-sm">
        <p><b>Nama User:</b> {{ $peminjaman->user->name }}</p>
        <p><b>Buku:</b> {{ $peminjaman->category->name }}</p>
        <p><b>Tanggal Kembali:</b> {{ $peminjaman->tanggal_kembali }}</p>
    </div>

    <form action="{{ route('petugas.pengingat.kirim', $peminjaman->id) }}"
          method="POST">
        @csrf

        <label class="block text-sm font-semibold mb-1">
            Pesan Pengingat
        </label>

        <textarea name="pesan"
                  rows="4"
                  required
                  class="w-full border rounded px-3 py-2 mb-4"
                  placeholder="Segera kembalikan buku sebelum jatuh tempo..."></textarea>

        <div class="flex justify-end gap-3">
            <a href="{{ route('petugas.riwayat') }}"
               class="px-4 py-2 bg-gray-400 text-white rounded">
                Batal
            </a>

            <button type="submit"
                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                Kirim Pengingat
            </button>
        </div>
    </form>

</div>

</body>
</html>
