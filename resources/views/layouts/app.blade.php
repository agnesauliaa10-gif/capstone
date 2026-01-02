<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Academic Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-[#EBF5EE]">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-md flex flex-col justify-between fixed h-full z-10">
            <div>
                <!-- Logo -->
                <div class="p-6 flex items-center gap-3">
                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-gray-500">
                        <!-- Placeholder Logo -->
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="font-bold text-xl text-gray-800 leading-tight">Telkom<br><span
                                class="text-gray-600 font-normal text-sm">University</span></h1>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="mt-6 px-4 space-y-2">
                    <a href="/dashboard"
                        class="flex items-center gap-3 px-4 py-3 {{ request()->is('dashboard') ? 'bg-[#00A79D] text-white shadow-sm' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg transition-colors">
                        <svg class="w-5 h-5 {{ request()->is('dashboard') ? 'text-white' : 'text-gray-500' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                            </path>
                        </svg>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <a href="/manajemen-bap"
                        class="flex items-center gap-3 px-4 py-3 {{ request()->is('manajemen-bap') ? 'bg-[#00A79D] text-white shadow-sm' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg transition-colors group">
                        <svg class="w-5 h-5 {{ request()->is('manajemen-bap') ? 'text-white' : 'text-gray-500 group-hover:text-gray-700' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        <span class="font-medium">Manajemen BAP</span>
                    </a>

                    <a href="/rekapitulasi"
                        class="flex items-center gap-3 px-4 py-3 {{ request()->is('rekapitulasi') ? 'bg-[#00A79D] text-white shadow-sm' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg transition-colors group">
                        <svg class="w-5 h-5 {{ request()->is('rekapitulasi') ? 'text-white' : 'text-gray-500 group-hover:text-gray-700' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z">
                            </path>
                        </svg>
                        <span class="font-medium">Rekapitulasi</span>
                    </a>

                    <a href="/pengaturan"
                        class="flex items-center gap-3 px-4 py-3 {{ request()->is('pengaturan') ? 'bg-[#00A79D] text-white shadow-sm' : 'text-gray-700 hover:bg-gray-50' }} rounded-lg transition-colors group">
                        <svg class="w-5 h-5 {{ request()->is('pengaturan') ? 'text-white' : 'text-gray-500 group-hover:text-gray-700' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span class="font-medium">Pengaturan</span>
                    </a>
                </nav>
            </div>

            <!-- Logout -->
            <div class="p-4 border-t border-gray-100">
                <a href="#"
                    class="flex items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                    <span class="font-medium">Keluar</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-64 overflow-y-auto">
            <!-- Top Bar -->
            <header class="bg-[#00A79D] text-white h-16 flex items-center justify-between px-8 shadow-sm">
                <div></div> <!-- Spacer for alignment if needed, or breadcrumbs -->
                <div class="flex items-center gap-6">
                    <span class="text-sm font-medium">LAA - Layanan Administrasi Akademik</span>

                    <div class="flex items-center gap-4">
                        <div class="flex items-center gap-2 cursor-pointer">
                            <span class="text-sm font-semibold">Staf LAA</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>

                        <button class="relative p-1 hover:bg-white/10 rounded-full transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                </path>
                            </svg>
                            <!-- Notification Dot -->
                            <span
                                class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full border border-[#00A79D]"></span>
                        </button>

                        <div
                            class="w-8 h-8 bg-white text-[#00A79D] rounded-full flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="p-8">
                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="px-8 py-6 text-sm text-gray-600">
                &copy; 2025 Telkom University
            </footer>
        </main>
    </div>
</body>

</html>