<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">✏️ Edit Buku</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('buku.update', $buku->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div>
                <label>Judul</label>
                <input type="text" name="judul" value="{{ $buku->judul }}" class="border rounded w-full p-2" required>
            </div>
            <div class="mt-4">
                <label>Penulis</label>
                <input type="text" name="penulis" value="{{ $buku->penulis }}" class="border rounded w-full p-2" required>
            </div>
            <div class="mt-4">
                <label>Penerbit</label>
                <input type="text" name="penerbit" value="{{ $buku->penerbit }}" class="border rounded w-full p-2" required>
            </div>
            <div class="mt-4">
                <label>Harga</label>
                <input type="number" name="harga" value="{{ $buku->harga }}" class="border rounded w-full p-2" required>
            </div>
            <div class="mt-4">
                <label>Tanggal Terbit</label>
                <input type="date" name="tgl_terbit" value="{{ $buku->tgl_terbit }}" class="border rounded w-full p-2" required>
            </div>
            <button type="submit" class="mt-4 bg-blue-500 text-white px-4 py-2 rounded">Update</button>
        </form>
    </div>
</x-app-layout>
