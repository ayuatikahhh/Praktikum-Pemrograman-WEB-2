<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-blue-700 leading-tight flex items-center gap-2">
                📚 Daftar Buku
            </h2>

            {{-- Tombol Tambah Buku --}}
            <a href="{{ route('buku.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded-lg shadow transition duration-200 ease-in-out flex items-center gap-2">
                Tambah Buku
            </a>
        </div>
    </x-slot>

    <div class="p-6 bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen">
        {{-- Search Bar --}}
        <div class="mb-6">
            <form action="{{ route('buku.index') }}" method="GET" class="flex items-center w-full md:w-1/2 mx-auto">
                <input type="text" name="search" placeholder="Cari buku berdasarkan judul atau penulis..."
                    class="flex-1 border border-blue-300 rounded-l-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <button type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-r-lg transition duration-200">
                    🔍
                </button>
            </form>
        </div>

        {{-- Notifikasi sukses --}}
        @if (session('success'))
            <div
                class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow transition-all w-full md:w-1/2 mx-auto">
                {{ session('success') }}
            </div>
        @endif

        {{-- Data Tabel Buku --}}
        <div class="overflow-x-auto bg-white rounded-xl shadow-lg p-4 w-full md:w-11/12 mx-auto">
            <table class="min-w-full text-left border-collapse">
                <thead>
                    <tr class="bg-blue-600 text-white uppercase text-sm">
                        <th class="px-6 py-3 border-b border-blue-400">Judul</th>
                        <th class="px-6 py-3 border-b border-blue-400">Penulis</th>
                        <th class="px-6 py-3 border-b border-blue-400">Penerbit</th>
                        <th class="px-6 py-3 border-b border-blue-400">Harga</th>
                        <th class="px-6 py-3 border-b border-blue-400">Tanggal Terbit</th>
                        <th class="px-6 py-3 border-b border-blue-400 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    @forelse ($bukus as $buku)
                        <tr class="hover:bg-blue-50 transition duration-150">
                            <td class="px-6 py-3 border-b border-gray-200">{{ $buku->judul }}</td>
                            <td class="px-6 py-3 border-b border-gray-200">{{ $buku->penulis }}</td>
                            <td class="px-6 py-3 border-b border-gray-200">{{ $buku->penerbit }}</td>
                            <td class="px-6 py-3 border-b border-gray-200 font-semibold text-blue-700">
                                Rp {{ number_format($buku->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-3 border-b border-gray-200">{{ $buku->tgl_terbit }}</td>

                            {{-- Tombol Edit & Hapus --}}
                            <td class="px-6 py-3 border-b border-gray-200 text-center flex justify-center gap-2">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('buku.edit', $buku->id) }}"
                                    class="inline-flex items-center gap-1 bg-blue-100 hover:bg-blue-200 text-blue-700 font-medium px-3 py-1 rounded-lg shadow-sm transition">
                                    <span>Edit</span>
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('buku.destroy', $buku->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin hapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        class="inline-flex items-center gap-1 bg-red-100 hover:bg-red-200 text-red-700 font-medium px-3 py-1 rounded-lg shadow-sm transition">
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-6 text-gray-500 italic">
                                Tidak ada data buku ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
