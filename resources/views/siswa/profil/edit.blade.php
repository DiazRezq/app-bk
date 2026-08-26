@php use Illuminate\Support\Facades\Storage; @endphp
<x-layouts.siswa title="Profil Saya">

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">

            {{-- Header --}}
            <div class="bg-violet-600 px-6 py-8 flex items-center gap-5">
                @if($profil && $profil->foto)
                    <img src="{{ Storage::url($profil->foto) }}"
                         class="w-20 h-20 rounded-full object-cover ring-4 ring-white/30">
                @else
                    <div class="w-20 h-20 rounded-full bg-white/20 flex items-center
                                justify-center text-white text-3xl font-bold">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                @endif
                <div>
                    <h2 class="text-white font-bold text-lg">{{ $user->name }}</h2>
                    <p class="text-violet-200 text-sm">
                        NIS: {{ $profil->nis ?? '-' }}
                    </p>
                    <span class="text-xs bg-white/20 text-white px-2.5 py-1 rounded-full mt-1 inline-block">
                        {{ $profil->kelas ?? '-' }} · {{ $profil->wali_kelas ?? 'Wali kelas belum diset' }}
                    </span>
                </div>
            </div>

            <form action="{{ route('siswa.profil.update') }}" method="POST"
                  enctype="multipart/form-data" class="p-6 space-y-5">
                @csrf
                @method('PUT')

                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3
                                rounded-lg text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('warning'))
                    <div class="bg-amber-50 border border-amber-200 text-amber-700 px-4 py-3
                                rounded-lg text-sm">
                        ⚠️ {{ session('warning') }}
                    </div>
                @endif

                {{-- Foto --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Foto Profil</label>
                    <div class="flex items-center gap-4">
                        @if($profil && $profil->foto)
                            <img src="{{ Storage::url($profil->foto) }}"
                                 class="w-16 h-16 rounded-full object-cover border-2 border-gray-100">
                        @else
                            <div class="w-16 h-16 rounded-full bg-violet-100 flex items-center
                                        justify-center text-violet-600 text-xl font-bold">
                                {{ substr($user->name, 0, 1) }}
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
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">Data Pribadi</h3>
                    <div class="space-y-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Lengkap</label>
                            <input type="text" name="nama" value="{{ old('nama', $user->name) }}" required
                                   class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                          focus:outline-none focus:ring-2 focus:ring-violet-300">
                            @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">NIS</label>
                                <input type="text" value="{{ $profil->nis ?? '-' }}" disabled
                                       class="w-full text-sm border border-gray-100 rounded-lg px-3 py-2.5
                                              bg-gray-50 text-gray-400 cursor-not-allowed">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Kelas</label>
                                <input type="text" value="{{ $profil->kelas ?? '-' }}" disabled
                                       class="w-full text-sm border border-gray-100 rounded-lg px-3 py-2.5
                                              bg-gray-50 text-gray-400 cursor-not-allowed">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Jenis Kelamin</label>
                            <select name="jenis_kelamin"
                                    class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                           focus:outline-none focus:ring-2 focus:ring-violet-300">
                                <option value="">-- Pilih --</option>
                                <option value="L" {{ old('jenis_kelamin', $profil->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin', $profil->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('jenis_kelamin') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir"
                                   value="{{ old('tanggal_lahir', $profil->tanggal_lahir ?? '') }}"
                                   class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                          focus:outline-none focus:ring-2 focus:ring-violet-300">
                            @error('tanggal_lahir') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Alamat</label>
                            <textarea name="alamat" rows="2"
                                      class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                             focus:outline-none focus:ring-2 focus:ring-violet-300">{{ old('alamat', $profil->alamat ?? '') }}</textarea>
                            @error('alamat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">No. HP Siswa</label>
                                <input type="text" name="no_hp"
                                       value="{{ old('no_hp', $profil->no_hp ?? '') }}"
                                       class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                              focus:outline-none focus:ring-2 focus:ring-violet-300">
                                @error('no_hp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Wali Kelas</label>
                                <input type="text" name="wali_kelas"
                                       value="{{ old('wali_kelas', $profil->wali_kelas ?? '') }}"
                                       class="w-full text-sm border border-gray-100 rounded-lg px-3 py-2.5
                                              bg-gray-50 text-gray-400 cursor-not-allowed" disabled>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-5">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">Data Orang Tua</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Orang Tua</label>
                            <input type="text" name="nama_ortu"
                                   value="{{ old('nama_ortu', $profil->nama_ortu ?? '') }}"
                                   class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                          focus:outline-none focus:ring-2 focus:ring-violet-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">No. HP Orang Tua</label>
                            <input type="text" name="no_hp_ortu"
                                   value="{{ old('no_hp_ortu', $profil->no_hp_ortu ?? '') }}"
                                   class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                          focus:outline-none focus:ring-2 focus:ring-violet-300">
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium
                                   px-5 py-2.5 rounded-lg transition-colors">
                        Simpan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>

</x-layouts.siswa>