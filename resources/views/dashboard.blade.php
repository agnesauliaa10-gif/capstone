@extends('layouts.app')

@section('content')
    <!-- Welcome Banner -->
    <div class="bg-[#009698] rounded-2xl p-8 text-white mb-8 relative overflow-hidden shadow-lg">
        <div class="relative z-10">
            <h2 class="text-2xl font-bold mb-1 flex items-center gap-2">
                Selamat Datang, Admin <span class="text-2xl">👋🏻</span>
            </h2>
            <p class="text-white/90 mb-6">Dashboard Statistik BAP - Semester Ganjil 2025/2026</p>

            <div class="inline-flex items-center bg-white/20 backdrop-blur-sm rounded-lg px-4 py-2 border border-white/30">
                <div class="text-sm">
                    <div class="text-xs text-white/80">Tanggal</div>
                    <div class="font-bold">29 November 2025</div>
                </div>
            </div>
        </div>
        <!-- Decorative Circle/Shape -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-16 -mt-16 blur-2xl"></div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Card 1 -->
        <div
            class="bg-gradient-to-b from-[#B8D8D0] to-[#A9CFC5] rounded-2xl p-6 shadow-sm border border-[#9BC1B6] h-32 relative flex items-start justify-between">
            <h3 class="font-bold text-gray-800 text-lg">Total BAP Masuk</h3>
            <div class="absolute bottom-4 right-6">
                
            </div>
        </div>

        <!-- Card 2 -->
        <div
            class="bg-gradient-to-b from-[#B8D8D0] to-[#A9CFC5] rounded-2xl p-6 shadow-sm border border-[#9BC1B6] h-32 relative flex items-start justify-between">
            <h3 class="font-bold text-gray-800 text-lg">Total BAP Terverifikasi</h3>
        </div>

        <!-- Card 3 -->
        <div
            class="bg-gradient-to-b from-[#B8D8D0] to-[#A9CFC5] rounded-2xl p-6 shadow-sm border border-[#9BC1B6] h-32 relative flex items-start justify-between">
            <h3 class="font-bold text-gray-800 text-lg">Total BAP Belum Terverifikasi</h3>
        </div>

        <!-- Card 4 -->
        <div
            class="bg-gradient-to-b from-[#B8D8D0] to-[#A9CFC5] rounded-2xl p-6 shadow-sm border border-[#9BC1B6] h-32 relative flex items-start justify-between">
            <h3 class="font-bold text-gray-800 text-lg">BAP Program Studi</h3>
        </div>
    </div>

    <!-- Graph Section -->
    <div class="bg-[#A9CFC5] rounded-2xl p-6 shadow-sm border border-[#9BC1B6] min-h-[300px] flex flex-col">
        <h3 class="font-bold text-gray-800 text-lg mb-4 text-center">Grafik BAP</h3>
        <div class="flex-1 flex items-center justify-center">
            <!-- Placeholder for Chart -->
            <div class="text-gray-600/50 italic">Chart Placeholder</div>
        </div>
    </div>
@endsection