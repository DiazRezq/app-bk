<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'App BK' }} — Siswa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans">

    <div id="sidebar-overlay"
         class="fixed inset-0 bg-black/50 z-20 hidden lg:hidden"
         onclick="toggleSidebar()"></div>

    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        <aside id="sidebar"
               class="fixed top-0 left-0 h-full w-64 bg-white border-r border-gray-200
                      z-30 transform -translate-x-full lg:translate-x-0 transition-transform duration-300">

            {{-- Brand --}}
            <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-100">
                <div class="w-9 h-9 bg-violet-600 rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-sm">BK</span>
                </div>
                <div>
                    <div class="font-bold text-gray-800 text-sm">App BK</div>
                    <div class="text-xs text-gray-400">Portal Siswa</div>
                </div>
            </div>

            {{-- User info --}}
            <div class="px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    @if(auth()->user()->siswaProfile?->foto)
                        <img src="{{ Storage::url(auth()->user()->siswaProfile->foto) }}"
                             class="w-10 h-10 rounded-full object-cover">
                    @else
                        <div class="w-10 h-10 rounded-full bg-violet-100 flex items-center
                                    justify-center text-violet-600 font-bold">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                    @endif
                    <div>
                        <div class="font-semibold text-gray-700 text-sm">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-gray-400">
                            {{ auth()->user()->siswaProfile->kelas ?? '-' }} ·
                            {{ auth()->user()->siswaProfile->nis ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Navigation --}}
            <nav class="px-3 py-4 space-y-1">

                <a href="{{ route('siswa.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                          {{ request()->routeIs('siswa.dashboard') ? 'bg-violet-50 text-violet-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('siswa.booking.create') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                          {{ request()->routeIs('siswa.booking.create') ? 'bg-violet-50 text-violet-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Ajukan Konseling
                </a>

                <a href="{{ route('siswa.booking.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                          {{ request()->routeIs('siswa.booking.index') ? 'bg-violet-50 text-violet-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Riwayat Booking
                    @php $pendingCount = auth()->user()->bookingsSebagaiSiswa()->where('status','pending')->count(); @endphp
                    @if($pendingCount > 0)
                        <span class="ml-auto text-xs bg-amber-100 text-amber-700 px-2 py-0.5 rounded-full">
                            {{ $pendingCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('siswa.laporan.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                          {{ request()->routeIs('siswa.laporan.*') ? 'bg-violet-50 text-violet-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Laporan & Psikotest
                </a>

                <a href="{{ route('siswa.instrumen.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                          {{ request()->routeIs('siswa.instrumen.*') ? 'bg-violet-50 text-violet-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Angket & Instrumen
                </a>

                <a href="{{ route('siswa.poin.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                          {{ request()->routeIs('siswa.poin.*') ? 'bg-violet-50 text-violet-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                    Poin Karakter
                </a>

                <a href="{{ route('siswa.profil.edit') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                          {{ request()->routeIs('siswa.profil.*') ? 'bg-violet-50 text-violet-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Profil Saya
                </a>

                <div class="pt-4 border-t border-gray-100 mt-4">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm
                                       font-medium text-red-500 hover:bg-red-50 w-full transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        {{-- Main content --}}
        <div class="flex-1 lg:ml-64 flex flex-col min-h-screen">

            <header class="sticky top-0 z-10 bg-white border-b border-gray-200 px-4 lg:px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <button onclick="toggleSidebar()"
                                class="lg:hidden p-2 rounded-lg hover:bg-gray-100">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <div class="text-sm text-gray-500">
                            <span class="text-gray-400">Siswa</span>
                            <span class="mx-1">/</span>
                            <span class="text-gray-800 font-medium">{{ $title ?? 'Dashboard' }}</span>
                        </div>
                    </div>

                    {{-- Notifikasi --}}
                    @php $unread = auth()->user()->unreadNotifications->count(); @endphp
                    <div class="flex items-center gap-3">
                        <a href="{{ route('siswa.laporan.index') }}"
                           class="relative p-2 rounded-lg hover:bg-gray-100 transition-colors">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            @if($unread > 0)
                                <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white
                                             text-xs rounded-full flex items-center justify-center font-bold">
                                    {{ $unread }}
                                </span>
                            @endif
                        </a>
                        @if(auth()->user()->siswaProfile?->foto)
                            <img src="{{ Storage::url(auth()->user()->siswaProfile->foto) }}"
                                 class="w-8 h-8 rounded-full object-cover">
                        @else
                            <div class="w-8 h-8 rounded-full bg-violet-100 flex items-center
                                        justify-center text-violet-600 text-xs font-bold">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 lg:p-6 pb-20 lg:pb-6">
                @if(session('success'))
                    <div class="mb-4 flex items-center gap-3 bg-green-50 border border-green-200
                                text-green-700 px-4 py-3 rounded-lg text-sm">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('warning'))
                    <div class="mb-4 flex items-center gap-3 bg-amber-50 border border-amber-200
                                text-amber-700 px-4 py-3 rounded-lg text-sm">
                        ⚠️ {{ session('warning') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    {{-- Mobile bottom nav --}}
    <nav class="lg:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-20">
        <div class="flex">
            <a href="{{ route('siswa.dashboard') }}"
               class="flex-1 flex flex-col items-center py-2 text-xs
                      {{ request()->routeIs('siswa.dashboard') ? 'text-violet-600' : 'text-gray-500' }}">
                <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Home
            </a>
            <a href="{{ route('siswa.booking.create') }}"
               class="flex-1 flex flex-col items-center py-2 text-xs
                      {{ request()->routeIs('siswa.booking.create') ? 'text-violet-600' : 'text-gray-500' }}">
                <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Konseling
            </a>
            <a href="{{ route('siswa.laporan.index') }}"
               class="flex-1 flex flex-col items-center py-2 text-xs relative
                      {{ request()->routeIs('siswa.laporan.*') ? 'text-violet-600' : 'text-gray-500' }}">
                <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Laporan
                @if($unread > 0)
                    <span class="absolute top-1 right-4 w-4 h-4 bg-red-500 text-white
                                 text-xs rounded-full flex items-center justify-center">
                        {{ $unread }}
                    </span>
                @endif
            </a>
            <a href="{{ route('siswa.poin.index') }}"
               class="flex-1 flex flex-col items-center py-2 text-xs
                      {{ request()->routeIs('siswa.poin.*') ? 'text-violet-600' : 'text-gray-500' }}">
                <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
                Poin
            </a>
            <a href="{{ route('siswa.profil.edit') }}"
               class="flex-1 flex flex-col items-center py-2 text-xs
                      {{ request()->routeIs('siswa.profil.*') ? 'text-violet-600' : 'text-gray-500' }}">
                <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Profil
            </a>
        </div>
    </nav>

    @if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#7c3aed',
                timer: 3000,
                timerProgressBar: true,
            });
        });
    </script>
    @endif

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const isOpen  = !sidebar.classList.contains('-translate-x-full');
        if (isOpen) {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        } else {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        }
    }
</script>
        {{-- Footer --}}
    <footer class="border-t border-gray-100 px-6 py-4 mt-auto">
        <p class="text-xs text-gray-400 text-center">
            © {{ date('Y') }} App BK — Bimbingan dan Konseling.
            Dikembangkan oleh Diaz Rezqi Firmansyah.
        </p>
    </footer>
</body>
</html>