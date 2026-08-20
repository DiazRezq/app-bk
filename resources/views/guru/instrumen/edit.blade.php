<x-layouts.guru title="Edit Instrumen">

    <div class="max-w-xl">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-sm font-semibold text-gray-700 mb-5">Edit Instrumen</h2>

            <form action="{{ route('guru.instrumen.update', $instrumen) }}" method="POST"
                  class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul Instrumen</label>
                    <input type="text" name="judul" value="{{ old('judul', $instrumen->judul) }}" required
                           class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                  focus:outline-none focus:ring-2 focus:ring-violet-300">
                    @error('judul') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
                    <textarea name="deskripsi" rows="3"
                              class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5
                                     focus:outline-none focus:ring-2 focus:ring-violet-300">{{ old('deskripsi', $instrumen->deskripsi) }}</textarea>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                            class="bg-violet-600 hover:bg-violet-700 text-white text-sm font-medium
                                   px-5 py-2.5 rounded-lg transition-colors">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('guru.instrumen.show', $instrumen) }}"
                       class="text-sm text-gray-500 hover:text-gray-700 px-3 py-2.5">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="h-16 lg:h-0"></div>

</x-layouts.guru>