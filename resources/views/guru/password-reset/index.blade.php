<x-layouts.guru title="Reset Password">

    <div class="max-w-lg">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-sm font-semibold text-gray-700 mb-2">Reset Password</h2>
            <p class="text-xs text-gray-400 mb-6">
                Ajukan permintaan reset password ke Super Admin. Setelah disetujui,
                kamu bisa mengatur password baru.
            </p>

            @if($request)
                @php
                    $statusClass = match($request->status) {
                        'pending'  => 'bg-amber-50 border-amber-200 text-amber-700',
                        'approved' => 'bg-green-50 border-green-200 text-green-700',
                        'rejected' => 'bg-red-50 border-red-200 text-red-700',
                        default    => 'bg-gray-50 border-gray-200 text-gray-700',
                    };
                    $statusLabel = match($request->status) {
                        'pending'  => '⏳ Menunggu persetujuan Super Admin',
                        'approved' => '✓ Disetujui — Kamu bisa set password baru sekarang',
                        'rejected' => '✕ Ditolak oleh Super Admin',
                        default    => '-',
                    };
                @endphp

                <div class="border rounded-lg p-4 mb-5 {{ $statusClass }}">
                    <p class="text-sm font-medium">{{ $statusLabel }}</p>
                    <p class="text-xs mt-1 opacity-70">
                        Diajukan: {{ $request->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>

                @if($request->status === 'approved' && !$request->password_baru)
                    <a href="{{ route('guru.password-reset.set') }}"
                       class="block w-full text-center bg-violet-600 hover:bg-violet-700 text-white
                              text-sm font-medium px-5 py-2.5 rounded-lg transition-colors mb-3">
                        Set Password Baru
                    </a>
                @endif

                @if($request->status === 'approved' && $request->password_baru)
                    <div class="bg-blue-50 border border-blue-200 text-blue-700 rounded-lg p-3 text-sm mb-4">
                        Password sudah berhasil diperbarui.
                    </div>
                @endif
            @endif

            @if(!$request || in_array($request->status, ['rejected', 'approved']))
                @if(!$request || $request->password_baru || $request->status === 'rejected')
                    <form action="{{ route('guru.password-reset.store') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full bg-violet-600 hover:bg-violet-700 text-white
                                       text-sm font-medium px-5 py-2.5 rounded-lg transition-colors">
                            Ajukan Permintaan Reset Password
                        </button>
                    </form>
                @endif
            @endif
        </div>
    </div>

</x-layouts.guru>