<x-layouts.superadmin title="Reset Password Guru">

    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="text-sm font-semibold text-gray-700">Permintaan Reset Password</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                        <th class="px-5 py-3 text-left">Guru</th>
                        <th class="px-5 py-3 text-left">Diajukan</th>
                        <th class="px-5 py-3 text-left">Status</th>
                        <th class="px-5 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($requests as $req)
                        @php
                            $statusClass = match($req->status) {
                                'pending'  => 'bg-amber-100 text-amber-700',
                                'approved' => 'bg-green-100 text-green-700',
                                'rejected' => 'bg-red-100 text-red-700',
                                default    => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center
                                                justify-center text-amber-700 text-xs font-bold">
                                        {{ substr($req->guru->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-800">
                                            {{ $req->guru->name }}
                                        </div>
                                        <div class="text-xs text-gray-400">
                                            {{ $req->guru->username }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-sm text-gray-600">
                                {{ $req->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-5 py-3">
                                <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $statusClass }}">
                                    {{ ucfirst($req->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                @if($req->status === 'pending')
                                    <div class="flex gap-2">
                                        <form action="{{ route('superadmin.password-reset.approve', $req) }}"
                                              method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="bg-green-50 hover:bg-green-100 text-green-700
                                                           text-xs font-medium px-3 py-1.5 rounded-lg
                                                           transition-colors">
                                                ✓ Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('superadmin.password-reset.reject', $req) }}"
                                              method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="bg-red-50 hover:bg-red-100 text-red-600
                                                           text-xs font-medium px-3 py-1.5 rounded-lg
                                                           transition-colors">
                                                ✕ Tolak
                                            </button>
                                        </form>
                                    </div>
                                @elseif($req->status === 'approved')
                                    <span class="text-xs text-gray-400">
                                        {{ $req->password_baru ? 'Sudah diset' : 'Belum diset guru' }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-sm text-gray-400">
                                Belum ada permintaan reset password.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4">{{ $requests->links() }}</div>
    </div>

</x-layouts.superadmin>