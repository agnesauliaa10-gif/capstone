@extends('layouts.app')

@section('content')
    <div class="bg-white rounded-2xl p-8 shadow-sm mb-8">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-1">Rekapitulasi</h2>
            <div class="flex items-center gap-2 text-gray-500 text-sm">
                <span>Periode : Ganjil (2025/2026)</span>
                <button class="text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                        </path>
                    </svg>
                </button>
            </div>
        </div>

        <form>
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Periode Ujian</label>
                <div class="relative">
                    <select
                        class="w-full appearance-none border border-gray-300 rounded-lg px-4 py-3 pr-10 focus:outline-none focus:ring-2 focus:ring-[#00A79D] focus:border-transparent bg-white text-gray-700">
                        <option>UTS Ganjil 2025/2026</option>
                        <option>UAS Ganjil 2025/2026</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Program Studi</label>
                <div class="relative">
                    <select
                        class="w-full appearance-none border border-gray-300 rounded-lg px-4 py-3 pr-10 focus:outline-none focus:ring-2 focus:ring-[#00A79D] focus:border-transparent bg-white text-gray-700">
                        <option>S1 Teknik Industri</option>
                        <option>S1 Sistem Informasi</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <label class="block text-gray-700 font-medium mb-2">Jenis Rekapitulasi</label>
                <div class="grid grid-cols-3 gap-4">
                    <label
                        class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                        <input type="radio" name="jenis_rekapitulasi"
                            class="w-5 h-5 text-[#00A79D] focus:ring-[#00A79D] border-gray-300">
                        <span class="ml-3 text-gray-700">Nama Pengawas</span>
                    </label>
                    <label
                        class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                        <input type="radio" name="jenis_rekapitulasi"
                            class="w-5 h-5 text-[#00A79D] focus:ring-[#00A79D] border-gray-300">
                        <span class="ml-3 text-gray-700">Mata Kuliah</span>
                    </label>
                    <label
                        class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                        <input type="radio" name="jenis_rekapitulasi"
                            class="w-5 h-5 text-[#00A79D] focus:ring-[#00A79D] border-gray-300">
                        <span class="ml-3 text-gray-700">Program Studi</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-center">
                <button type="button"
                    class="bg-[#2D9C75] hover:bg-[#258563] text-white font-bold py-3 px-12 rounded-lg shadow-md transition-colors w-full md:w-auto min-w-[200px]">
                    Generate
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl p-8 shadow-sm">
        <h3 class="text-lg font-bold text-gray-800 mb-6">Export Data</h3>
        <div class="grid grid-cols-3 gap-6">
            <button
                class="flex items-center justify-center gap-3 bg-red-100 hover:bg-red-200 text-red-700 font-semibold py-4 px-6 rounded-lg transition-colors border border-red-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Export PDF
            </button>
            <button
                class="flex items-center justify-center gap-3 bg-green-100 hover:bg-green-200 text-green-700 font-semibold py-4 px-6 rounded-lg transition-colors border border-green-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Export Excel
            </button>
            <button
                class="flex items-center justify-center gap-3 bg-blue-100 hover:bg-blue-200 text-blue-700 font-semibold py-4 px-6 rounded-lg transition-colors border border-blue-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                    </path>
                </svg>
                Print
            </button>
        </div>
    </div>
@endsection