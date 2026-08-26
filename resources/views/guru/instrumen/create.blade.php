<x-layouts.guru title="Buat Instrumen Baru">

    <div class="max-w-xl">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-sm font-semibold text-gray-700 mb-5">Buat Instrumen Baru</h2>

            <form action="{{ route('guru.instrumen.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Judul Instrumen
                    </label>
                    <input type="text" name="judul" value="{{ old('judul') }}" required
                           placeholder="contoh: Angket Kebutuhan Siswa Kelas 9"
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                  focus:outline-none focus:ring-2 focus:ring-violet-300">
                    @error('judul')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Deskripsi
                        <span class="text-gray-400 font-normal">(opsional)</span>
                    </label>
                    <textarea name="deskripsi" rows="3"
                              placeholder="Jelaskan tujuan angket ini..."
                              class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                     focus:outline-none focus:ring-2 focus:ring-violet-300
                                     placeholder-gray-300">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="bg-amber-50 border border-amber-200 rounded-lg p-3">
                    <p class="text-xs text-amber-700">
                        💡 Setelah instrumen dibuat, kamu bisa menambahkan pertanyaan sebelum mempublikasikannya ke siswa.
                    </p>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                            class="bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium
                                   px-5 py-2.5 rounded-lg transition-colors">
                        Buat Instrumen
                    </button>
                    <a href="{{ route('guru.instrumen.index') }}"
                       class="text-sm text-gray-500 hover:text-gray-700 px-3 py-2.5">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="h-16 lg:h-0"></div>

</x-layouts.guru>