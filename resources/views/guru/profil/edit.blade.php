<x-layouts.guru title="Profil Saya">

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">

            {{-- Header --}}
            <div class="bg-violet-600 px-6 py-8 flex items-center gap-5">
                @if(auth()->user()->foto)
                    <img src="{{ Storage::url(auth()->user()->foto) }}"
                         class="w-20 h-20 rounded-full object-cover ring-4 ring-white/30">
                @else
                    <div class="w-20 h-20 rounded-full bg-white/20 flex items-center
                                justify-center text-white text-3xl font-bold">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                @endif
                <div>
                    <h2 class="text-white font-bold text-lg">{{ auth()->user()->name }}</h2>
                    <p class="text-violet-200 text-sm">{{ auth()->user()->username }}</p>
                    <span class="text-xs bg-white/20 text-white px-2.5 py-1 rounded-full mt-1 inline-block">
                        Guru BK
                    </span>
                </div>
            </div>

            {{-- Form --}}
            <form action="{{ route('guru.profil.update') }}" method="POST"
                  enctype="multipart/form-data" class="p-6 space-y-5">
                @csrf
                @method('PUT')

                {{-- Foto --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Foto Profil
                    </label>
                    <div class="flex items-center gap-4">
                        @if(auth()->user()->foto)
                            <img src="{{ Storage::url(auth()->user()->foto) }}"
                                 class="w-16 h-16 rounded-full object-cover border-2 border-gray-100">
                        @else
                            <div class="w-16 h-16 rounded-full bg-violet-100 flex items-center
                                        justify-center text-violet-600 text-xl font-bold border-2 border-gray-100">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <input type="file" name="foto" accept="image/jpg,image/jpeg,image/png"
                                   class="text-sm text-gray-500 file:mr-3 file:py-2 file:px-4
                                          file:rounded-lg file:border-0 file:text-sm file:font-medium
                                          file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100">
                            <p class="text-xs text-gray-400 mt-1">JPG/PNG, maksimal 2MB</p>
                        </div>
                    </div>
                    @error('foto') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="border-t border-gray-100 pt-5">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">Informasi Akun</h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Nama Lengkap
                            </label>
                            <input type="text" name="name"
                                   value="{{ old('name', auth()->user()->name) }}" required
                                   class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                          focus:outline-none focus:ring-2 focus:ring-violet-300">
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Username
                            </label>
                            <input type="text" value="{{ auth()->user()->username }}" disabled
                                   class="w-full text-sm border border-gray-100 rounded-lg px-3 py-2.5
                                          bg-gray-50 text-gray-400 cursor-not-allowed">
                            <p class="text-xs text-gray-400 mt-1">Username tidak bisa diubah</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                            <input type="email" name="email"
                                   value="{{ old('email', auth()->user()->email) }}"
                                   class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                          focus:outline-none focus:ring-2 focus:ring-violet-300">
                            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-5">
                    <h3 class="text-sm font-semibold text-gray-700 mb-1">Ubah Password</h3>
                    <p class="text-xs text-gray-400 mb-4">Kosongkan jika tidak ingin mengubah password</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Password Baru
                            </label>
                            <input type="password" name="password" minlength="8"
                                   class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                          focus:outline-none focus:ring-2 focus:ring-violet-300">
                            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Konfirmasi Password
                            </label>
                            <input type="password" name="password_confirmation" minlength="8"
                                   class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                          focus:outline-none focus:ring-2 focus:ring-violet-300">
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium
                                   px-5 py-2.5 rounded-lg transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="h-16 lg:h-0"></div>

</x-layouts.guru>