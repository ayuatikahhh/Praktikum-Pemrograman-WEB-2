<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">➕ Tambah Buku</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('buku.store') }}" method="POST">
            @csrf
            <div>
                <label>Judul</label>
                <input type="text" name="judul" class="border rounded w-full p-2" required>
            </div>
            <div class="mt-4">
                <label>Penulis</label>
                <input type="text" name="penulis" class="border rounded w-full p-2" required>
            </div>
            <div class="mt-4">
                <label>Penerbit</label>
                <input type="text" name="penerbit" class="border rounded w-full p-2" required>
            </div>
            <div class="mt-4">
                <label>Harga</label>
                <input type="number" name="harga" class="border rounded w-full p-2" required>
            </div>
            <div class="mt-4">
                <label>Tanggal Terbit</label>
                <input type="date" name="tgl_terbit" class="border rounded w-full p-2" required>
            </div>
            <button type="submit" class="mt-4 bg-green-500 text-white px-4 py-2 rounded">Simpan</button>
        </form>
    </div>
</x-app-layout>
