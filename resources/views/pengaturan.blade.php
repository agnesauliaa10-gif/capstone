@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-2xl p-8 shadow-sm">
        <div class="flex items-center gap-6 mb-8">
            <div class="w-24 h-24 bg-[#2D9C75] rounded-full flex items-center justify-center text-white text-4xl font-bold">
                A
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Staff LAA</h2>
                <p class="text-gray-600 text-lg">Administrator</p>
                <button class="text-[#2D9C75] font-semibold mt-1 hover:underline">Ubah Foto Profil</button>
            </div>
        </div>

        <form>
            <div class="mb-6">
                <label class="block text-gray-800 font-semibold mb-2">Nama Lengkap</label>
                <input type="text"
                    class="w-full px-4 py-3 border border-gray-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00A79D] focus:border-transparent">
            </div>

            <div class="mb-6">
                <label class="block text-gray-800 font-semibold mb-2">Email</label>
                <input type="email"
                    class="w-full px-4 py-3 border border-gray-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00A79D] focus:border-transparent">
            </div>

            <div class="mb-8">
                <label class="block text-gray-800 font-semibold mb-2">No. Telepon</label>
                <input type="tel"
                    class="w-full px-4 py-3 border border-gray-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00A79D] focus:border-transparent">
            </div>

            <div class="border-t border-gray-300 pt-8 mb-8">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Ubah Password</h3>

                <div class="mb-6">
                    <label class="block text-gray-800 font-medium mb-2">Password Lama</label>
                    <input type="password"
                        class="w-full px-4 py-3 border border-gray-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00A79D] focus:border-transparent">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-800 font-medium mb-2">Password Baru</label>
                    <input type="password"
                        class="w-full px-4 py-3 border border-gray-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00A79D] focus:border-transparent">
                </div>

                <div class="mb-8">
                    <label class="block text-gray-800 font-medium mb-2">Konfirmasi Password Baru</label>
                    <input type="password"
                        class="w-full px-4 py-3 border border-gray-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00A79D] focus:border-transparent">
                </div>
            </div>

            <div class="flex justify-end gap-4">
                <button type="button"
                    class="bg-[#2D9C75] hover:bg-[#258563] text-white font-bold py-3 px-8 rounded-lg shadow-md transition-colors">
                    Simpan Perubahan
                </button>
                <button type="button"
                    class="bg-[#EF4444] hover:bg-[#DC2626] text-white font-bold py-3 px-8 rounded-lg shadow-md transition-colors">
                    Batal
                </button>
            </div>
        </form>
    </div>
@endsection