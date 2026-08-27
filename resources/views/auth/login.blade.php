<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — App BK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-violet-50 via-white to-indigo-50
             flex items-center justify-center p-4">

    <div class="w-full max-w-4xl bg-white rounded-3xl shadow-xl overflow-hidden flex">

        {{-- Panel kiri — Ilustrasi --}}
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-violet-600 to-indigo-700
                    flex-col items-center justify-center p-10 relative overflow-hidden">

            {{-- Background decorations --}}
            <div class="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-full -translate-y-20 translate-x-20"></div>
            <div class="absolute bottom-0 left-0 w-56 h-56 bg-white/10 rounded-full translate-y-28 -translate-x-20"></div>
            <div class="absolute top-1/2 left-0 w-20 h-20 bg-violet-400/30 rounded-full -translate-x-10"></div>

            {{-- Ilustrasi SVG bertema BK --}}
            <div class="relative z-10 w-full max-w-xs">
                <svg viewBox="0 0 400 380" xmlns="http://www.w3.org/2000/svg" class="w-full drop-shadow-2xl">

                    {{-- Meja konseling --}}
                    <rect x="80" y="260" width="240" height="16" rx="8" fill="#c4b5fd"/>
                    <rect x="100" y="276" width="16" height="60" rx="4" fill="#a78bfa"/>
                    <rect x="284" y="276" width="16" height="60" rx="4" fill="#a78bfa"/>

                    {{-- Laptop di meja --}}
                    <rect x="155" y="220" width="90" height="55" rx="6" fill="#1e1b4b"/>
                    <rect x="160" y="225" width="80" height="44" rx="4" fill="#3730a3"/>
                    {{-- Layar laptop --}}
                    <rect x="164" y="229" width="72" height="36" rx="2" fill="#4f46e5"/>
                    {{-- Konten layar --}}
                    <rect x="168" y="233" width="30" height="3" rx="1.5" fill="white" opacity="0.7"/>
                    <rect x="168" y="239" width="50" height="2" rx="1" fill="white" opacity="0.4"/>
                    <rect x="168" y="244" width="40" height="2" rx="1" fill="white" opacity="0.4"/>
                    <rect x="168" y="249" width="45" height="2" rx="1" fill="white" opacity="0.4"/>
                    {{-- Keyboard --}}
                    <rect x="148" y="275" width="104" height="8" rx="3" fill="#312e81"/>
                    <rect x="190" y="283" width="20" height="3" rx="1.5" fill="#4338ca"/>

                    {{-- KARAKTER GURU (kiri) --}}
                    {{-- Kepala --}}
                    <ellipse cx="145" cy="155" rx="28" ry="30" fill="#fbbf24"/>
                    {{-- Rambut --}}
                    <path d="M118 148 Q120 120 145 115 Q170 120 172 148 Q165 130 145 128 Q125 130 118 148Z" fill="#1f2937"/>
                    {{-- Wajah --}}
                    <circle cx="136" cy="155" r="3" fill="#92400e"/>
                    <circle cx="154" cy="155" r="3" fill="#92400e"/>
                    <path d="M137 165 Q145 172 153 165" stroke="#92400e" stroke-width="2" fill="none" stroke-linecap="round"/>
                    {{-- Kacamata --}}
                    <rect x="131" y="151" width="12" height="8" rx="3" fill="none" stroke="#1f2937" stroke-width="1.5"/>
                    <rect x="147" y="151" width="12" height="8" rx="3" fill="none" stroke="#1f2937" stroke-width="1.5"/>
                    <line x1="143" y1="155" x2="147" y2="155" stroke="#1f2937" stroke-width="1.5"/>
                    {{-- Leher --}}
                    <rect x="138" y="183" width="14" height="15" rx="4" fill="#fbbf24"/>
                    {{-- Baju guru (jas) --}}
                    <path d="M105 260 L108 198 Q120 192 145 190 Q170 192 182 198 L185 260Z" fill="#1e40af"/>
                    {{-- Kemeja dalam --}}
                    <path d="M138 198 L145 210 L152 198 L145 195Z" fill="white"/>
                    {{-- Kerah jas --}}
                    <path d="M108 198 L138 198 L133 215 L108 220Z" fill="#1e3a8a"/>
                    <path d="M182 198 L152 198 L157 215 L182 220Z" fill="#1e3a8a"/>
                    {{-- Tangan kiri --}}
                    <path d="M108 200 Q90 215 88 240" stroke="#1e40af" stroke-width="18" stroke-linecap="round" fill="none"/>
                    <ellipse cx="87" cy="244" rx="10" ry="12" fill="#fbbf24"/>
                    {{-- Tangan kanan --}}
                    <path d="M182 200 Q200 215 202 235" stroke="#1e40af" stroke-width="18" stroke-linecap="round" fill="none"/>
                    <ellipse cx="202" cy="239" rx="10" ry="12" fill="#fbbf24"/>
                    {{-- Pensil di tangan kanan --}}
                    <rect x="206" y="220" width="5" height="30" rx="2" fill="#fef08a" transform="rotate(15 206 220)"/>
                    <polygon points="211,248 208,255 214,252" fill="#f87171"/>

                    {{-- KARAKTER SISWA (kanan) --}}
                    {{-- Kepala --}}
                    <ellipse cx="268" cy="158" rx="26" ry="28" fill="#fed7aa"/>
                    {{-- Rambut --}}
                    <path d="M243 152 Q244 126 268 120 Q292 126 293 152 Q287 134 268 132 Q249 134 243 152Z" fill="#7c3aed"/>
                    {{-- Wajah --}}
                    <circle cx="260" cy="157" r="3" fill="#9a3412"/>
                    <circle cx="276" cy="157" r="3" fill="#9a3412"/>
                    <path d="M261 167 Q268 173 275 167" stroke="#9a3412" stroke-width="2" fill="none" stroke-linecap="round"/>
                    {{-- Pipi blush --}}
                    <ellipse cx="256" cy="163" rx="6" ry="4" fill="#fca5a5" opacity="0.5"/>
                    <ellipse cx="280" cy="163" rx="6" ry="4" fill="#fca5a5" opacity="0.5"/>
                    {{-- Leher --}}
                    <rect x="260" y="184" width="14" height="14" rx="4" fill="#fed7aa"/>
                    {{-- Baju siswa (seragam) --}}
                    <path d="M228 260 L231 200 Q243 194 268 192 Q293 194 305 200 L308 260Z" fill="#ffffff"/>
                    {{-- Aksen seragam biru --}}
                    <path d="M231 200 L228 260 L240 260 L243 205Z" fill="#dbeafe"/>
                    <path d="M305 200 L308 260 L296 260 L293 205Z" fill="#dbeafe"/>
                    {{-- Dasi --}}
                    <path d="M261 198 L268 210 L275 198 L272 192 L264 192Z" fill="#7c3aed"/>
                    {{-- Buku di tangan --}}
                    <rect x="288" y="215" width="28" height="38" rx="3" fill="#a78bfa"/>
                    <rect x="291" y="218" width="22" height="32" rx="2" fill="#ede9fe"/>
                    <line x1="293" y1="224" x2="311" y2="224" stroke="#a78bfa" stroke-width="1.5"/>
                    <line x1="293" y1="229" x2="311" y2="229" stroke="#a78bfa" stroke-width="1.5"/>
                    <line x1="293" y1="234" x2="307" y2="234" stroke="#a78bfa" stroke-width="1.5"/>
                    {{-- Tangan kiri siswa --}}
                    <path d="M231 202 Q215 218 214 242" stroke="white" stroke-width="17" stroke-linecap="round" fill="none"/>
                    <ellipse cx="213" cy="246" rx="10" ry="11" fill="#fed7aa"/>
                    {{-- Tangan kanan siswa --}}
                    <path d="M305 202 Q315 215 315 225" stroke="white" stroke-width="17" stroke-linecap="round" fill="none"/>

                    {{-- Chat bubble dari guru --}}
                    <rect x="50" y="85" width="115" height="42" rx="12" fill="white" opacity="0.95"/>
                    <polygon points="88,127 80,140 100,127" fill="white" opacity="0.95"/>
                    <text x="65" y="103" font-size="10" fill="#4f46e5" font-family="Arial" font-weight="bold">Halo! Ada yang</text>
                    <text x="65" y="116" font-size="10" fill="#4f46e5" font-family="Arial" font-weight="bold">bisa saya bantu? 😊</text>

                    {{-- Chat bubble dari siswa --}}
                    <rect x="240" y="88" width="125" height="42" rx="12" fill="#ede9fe" opacity="0.95"/>
                    <polygon points="272,130 284,143 288,130" fill="#ede9fe" opacity="0.95"/>
                    <text x="253" y="106" font-size="10" fill="#4f46e5" font-family="Arial" font-weight="bold">Saya mau konsultasi</text>
                    <text x="253" y="119" font-size="10" fill="#4f46e5" font-family="Arial" font-weight="bold">soal karir, Bu! 📚</text>

                    {{-- Dekorasi bintang kecil --}}
                    <text x="40" y="200" font-size="16">⭐</text>
                    <text x="340" y="180" font-size="12">✨</text>
                    <text x="360" y="240" font-size="10">💫</text>

                </svg>
            </div>

            {{-- Teks panel kiri --}}
            <div class="relative z-10 text-center mt-4">
                <h2 class="text-white font-bold text-xl mb-2">Selamat Datang</h2>
                <p class="text-violet-200 text-sm leading-relaxed">
                    Platform Bimbingan & Konseling<br>untuk mendukung perkembangan siswa
                </p>
            </div>

            {{-- Dots dekoratif --}}
            <div class="relative z-10 flex gap-2 mt-6">
                <div class="w-2 h-2 rounded-full bg-white"></div>
                <div class="w-2 h-2 rounded-full bg-white/40"></div>
                <div class="w-2 h-2 rounded-full bg-white/40"></div>
            </div>
        </div>

        {{-- Panel kanan — Form login --}}
        <div class="w-full lg:w-1/2 flex flex-col justify-center px-8 py-10 lg:px-12">

            {{-- Logo mobile --}}
            <div class="flex items-center gap-2 mb-8 lg:mb-10">
                <div class="w-9 h-9 bg-violet-600 rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-sm">BK</span>
                </div>
                <div>
                    <div class="font-bold text-gray-800">App BK</div>
                    <div class="text-xs text-gray-400">Bimbingan & Konseling</div>
                </div>
            </div>

            <h1 class="text-2xl font-bold text-gray-800 mb-1">Masuk ke Akun</h1>
            <p class="text-sm text-gray-500 mb-8">
                Selamat datang kembali! Silakan masuk untuk melanjutkan.
            </p>

            {{-- Session errors --}}
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3
                            rounded-xl text-sm mb-5 flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Username --}}
                <div>
                    <label for="username"
                           class="block text-sm font-medium text-gray-700 mb-1.5">
                        Username / NIS
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <input id="username" type="text" name="username"
                               value="{{ old('username') }}" required autofocus
                               placeholder="Masukkan username atau NIS"
                               class="w-full pl-10 pr-4 py-3 text-sm border border-gray-200 rounded-xl
                                      focus:outline-none focus:ring-2 focus:ring-violet-300 focus:border-violet-400
                                      transition-colors bg-gray-50 focus:bg-white">
                    </div>
                </div>

                {{-- Password --}}
                <div>
                    <label for="password"
                           class="block text-sm font-medium text-gray-700 mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input id="password" type="password" name="password" required
                               placeholder="Masukkan password"
                               class="w-full pl-10 pr-12 py-3 text-sm border border-gray-200 rounded-xl
                                      focus:outline-none focus:ring-2 focus:ring-violet-300 focus:border-violet-400
                                      transition-colors bg-gray-50 focus:bg-white">
                        {{-- Toggle show/hide password --}}
                        <button type="button" onclick="togglePassword()"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg id="eye-icon" class="w-5 h-5 text-gray-400 hover:text-gray-600"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Remember me --}}
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" id="remember"
                               class="w-4 h-4 rounded border-gray-300 text-violet-600
                                      focus:ring-violet-500 accent-violet-600">
                        <span class="text-sm text-gray-600">Ingat saya</span>
                    </label>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full bg-violet-600 hover:bg-violet-700 text-white font-semibold
                               py-3 rounded-xl transition-colors text-sm shadow-lg shadow-violet-200
                               hover:shadow-violet-300">
                    Masuk
                </button>
            </form>

            {{-- Info --}}
            <div class="mt-6 p-4 bg-violet-50 border border-violet-100 rounded-xl">
                <p class="text-xs text-violet-700 font-medium mb-2">ℹ️ Informasi Login:</p>
                <div class="space-y-1 text-xs text-violet-600">
                    <p>• <strong>Siswa</strong> — Username & password = NIS</p>
                    <p>• <strong>Guru BK</strong> — Username sesuai yang diberikan admin</p>
                    <p>• <strong>Admin</strong> — Hubungi Super Admin sekolah</p>
                </div>
            </div>

            {{-- Footer --}}
            <p class="text-xs text-gray-400 text-center mt-6">
                © {{ date('Y') }} App BK — Bimbingan & Konseling
            </p>
        </div>
    </div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon  = document.getElementById('eye-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7
                         a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878
                         9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3
                         3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543
                         7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>`;
        } else {
            input.type = 'password';
            icon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542
                         7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>`;
        }
    }
</script>

</body>
</html>