@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800 mb-1">Daftar Berita Acara Pelaksanaan Ujian</h2>
        <div class="flex items-center gap-2 text-gray-600 text-sm">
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

    <!-- Filters -->
    <div class="bg-white p-4 rounded-t-lg border-b border-gray-100 flex justify-between items-center">
        <div class="relative w-64">
            <input type="text" placeholder="Search...."
                class="w-full pl-4 pr-10 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00A79D] focus:border-transparent text-sm">
            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>

        <div class="relative">
            <button
                class="flex items-center gap-2 px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50 bg-white">
                <span>Semua</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-b-lg shadow-sm overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-white text-gray-700 font-bold border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4">Kode BAP</th>
                    <th class="px-6 py-4">Tanggal Ujian</th>
                    <th class="px-6 py-4">Nama Pengawas</th>
                    <th class="px-6 py-4">Mata Kuliah</th>
                    <th class="px-6 py-4">Program Studi</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-900">BAP-234011</td>
                    <td class="px-6 py-4 text-gray-600">2025-09-11</td>
                    <td class="px-6 py-4 text-gray-600">Joharis</td>
                    <td class="px-6 py-4 text-gray-600">Capstone</td>
                    <td class="px-6 py-4 text-gray-600">TI-46-03</td>
                    <td class="px-6 py-4">
                        <span class="text-green-600 font-medium">Verified</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <button
                                class="text-yellow-500 hover:text-yellow-600 p-1 bg-yellow-50 rounded border border-yellow-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                    </path>
                                </svg>
                            </button>
                            <button
                                class="text-green-500 hover:text-green-600 p-1 bg-green-50 rounded border border-green-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </button>
                            <button class="text-blue-500 hover:text-blue-600 p-1 bg-blue-50 rounded border border-blue-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
                <!-- Empty rows for visual consistency with design -->
                @for ($i = 0; $i < 9; $i++)
                    <tr class="hover:bg-gray-50 h-14">
                        <td class="px-6 py-4"></td>
                        <td class="px-6 py-4"></td>
                        <td class="px-6 py-4"></td>
                        <td class="px-6 py-4"></td>
                        <td class="px-6 py-4"></td>
                        <td class="px-6 py-4"></td>
                        <td class="px-6 py-4"></td>
                    </tr>
                @endfor
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4 text-xs text-gray-500">
        Showing 1 to 10 of 10 entries
    </div>
@endsection