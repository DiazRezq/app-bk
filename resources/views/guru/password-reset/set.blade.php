<x-layouts.guru title="Set Password Baru">

    <div class="max-w-md">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-sm font-semibold text-gray-700 mb-1">Set Password Baru</h2>
            <p class="text-xs text-gray-400 mb-5">
                Permintaan reset password kamu telah disetujui. Silakan set password baru.
            </p>

            <form action="{{ route('guru.password-reset.set-password') }}" method="POST"
                  class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Password Baru
                    </label>
                    <input type="password" name="password" required minlength="8"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                  focus:outline-none focus:ring-2 focus:ring-violet-300">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Konfirmasi Password Baru
                    </label>
                    <input type="password" name="password_confirmation" required minlength="8"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                  focus:outline-none focus:ring-2 focus:ring-violet-300">
                </div>

                <button type="submit"
                        class="w-full bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium
                               px-5 py-2.5 rounded-lg transition-colors">
                    Simpan Password Baru
                </button>
            </form>
        </div>
    </div>

</x-layouts.guru>