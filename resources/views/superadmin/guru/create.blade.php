<x-layouts.superadmin title="Tambah Guru / Admin">

    <div class="max-w-xl">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-sm font-semibold text-gray-700 mb-5">Tambah Akun Guru / Admin</h2>

            <form action="{{ route('superadmin.guru.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                  focus:outline-none focus:ring-2 focus:ring-amber-300">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" required
                               class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                      focus:outline-none focus:ring-2 focus:ring-amber-300">
                        @error('username') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                      focus:outline-none focus:ring-2 focus:ring-amber-300">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Role</label>
                    <select name="role" required
                            class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                   focus:outline-none focus:ring-2 focus:ring-amber-300">
                        <option value="guru">Guru BK</option>
                        <option value="super_admin">Super Admin</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                    <input type="password" name="password" required minlength="8"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                  focus:outline-none focus:ring-2 focus:ring-amber-300">
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                            class="bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium
                                   px-5 py-2.5 rounded-lg transition-colors">
                        Buat Akun
                    </button>
                    <a href="{{ route('superadmin.guru.index') }}"
                       class="text-sm text-gray-500 hover:text-gray-700 px-3 py-2.5">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</x-layouts.superadmin>