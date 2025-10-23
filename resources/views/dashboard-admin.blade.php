

<x-app-layout>
    <x-slot name="header">
       <div class="flex justify-between items-center">
        <h2 class="font-bold text-xl text-blue-700 leading-tight flex items-center gap-2">
            Dashboard Admin
        </h2>

        {{-- Tombol Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2 rounded-lg shadow transition">
                Logout
            </button>
        </form>
    </div>
    </x-slot>

    <div class="p-6 bg-blue-50 min-h-screen">
        <h3 class="text-lg font-semibold mb-4">Selamat datang, {{ Auth::user()->name }}!</h3>

        <p class="text-gray-700 mb-6">
            Anda login sebagai <span class="font-bold text-blue-700">Admin</span>.
        </p>

        {{-- Tambahkan tampilan buku langsung di sini --}}
        <div class="mt-6">
            <a href="{{ route('buku.index') }}" 
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                📚 Kelola Daftar Buku
            </a>
        </div>
    </div>
</x-app-layout>
