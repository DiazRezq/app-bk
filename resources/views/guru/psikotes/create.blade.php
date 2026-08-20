<x-layouts.guru title="Upload Psikotest">

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-sm font-semibold text-gray-700 mb-5">Upload Hasil Psikotest</h2>

            <form action="{{ route('guru.psikotes.store') }}" method="POST" enctype="multipart/form-data"
                  class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Pilih Siswa</label>
                    <select name="siswa_id" required
                            class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                   focus:outline-none focus:ring-2 focus:ring-violet-300">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($siswas as $siswa)
                            <option value="{{ $siswa->id }}">
                                {{ $siswa->name }} ({{ $siswa->siswaProfile->nis ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                    @error('siswa_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Tes</label>
                        <input type="text" name="nama_tes" value="{{ old('nama_tes') }}" required
                               placeholder="contoh: MBTI, IQ Test, Minat Bakat"
                               class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                      focus:outline-none focus:ring-2 focus:ring-violet-300">
                        @error('nama_tes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Biro Psikotes</label>
                        <input type="text" name="biro_psikotes" value="{{ old('biro_psikotes') }}"
                               placeholder="Nama biro (opsional)"
                               class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                      focus:outline-none focus:ring-2 focus:ring-violet-300">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Tes</label>
                    <input type="date" name="tanggal_tes" value="{{ old('tanggal_tes') }}" required
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                  focus:outline-none focus:ring-2 focus:ring-violet-300">
                    @error('tanggal_tes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">File Hasil (PDF)</label>
                    <div class="border-2 border-dashed border-gray-200 rounded-lg p-6 text-center
                                hover:border-violet-300 transition-colors">
                        <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        <input type="file" name="file_hasil" accept=".pdf" required
                               class="text-sm text-gray-500">
                        <p class="text-xs text-gray-400 mt-1">Format PDF, maksimal 5MB</p>
                    </div>
                    @error('file_hasil') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Catatan</label>
                    <textarea name="catatan" rows="3"
                              class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                     focus:outline-none focus:ring-2 focus:ring-violet-300"
                              placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                            class="bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium
                                   px-5 py-2.5 rounded-lg transition-colors">
                        Upload Psikotest
                    </button>
                    <a href="{{ route('guru.psikotes.index') }}"
                       class="text-sm text-gray-500 hover:text-gray-700 px-5 py-2.5">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="h-16 lg:h-0"></div>

</x-layouts.guru>