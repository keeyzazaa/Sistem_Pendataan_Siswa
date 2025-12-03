<x-app-layout>

    <section class="bg-gray-100 dark:bg-gray-900 py-8">
        <div class="max-w-6xl mx-auto px-4">

            <!-- Header Page -->
            <div class="flex justify-between items-center mb-6 px-1">
                <div>
                    <h2 class="text-3xl font-bold text-stone-800 mb-1">Kelas</h2>
                    <p class="text-sm text-stone-500">Digunakan untuk mengatur data kelas, termasuk nama, tingkat, dan
                        wali kelas.</p>
                </div>

                <a href="{{ route('kelas.create') }}"
                    class="border border-gray-400 text-stone-800 hover:bg-stone-800 hover:text-white transition-all font-medium rounded-full text-sm px-6 py-2 flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Kelas
                </a>
            </div>

            @if (session('action'))
                <div
                    class="w-full mb-4 bg-lime-400 text-stone-800 font-medium px-6 py-5 rounded-3xl shadow-sm flex items-center gap-2">

                    {{-- Icon Check --}}
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>

                    @if (session('action') === 'tambah')
                        kelas berhasil ditambahkan!
                    @elseif (session('action') === 'edit')
                        Kelas berhasil diperbarui!
                    @elseif (session('action') === 'hapus')
                        Kelas berhasil dihapus!
                    @endif

                </div>
            @endif

            <!-- Table Card -->
            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-lg overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-stone-800 dark:text-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-sm font-medium">Nama Kelas</th>
                            <th class="px-6 py-4 text-sm font-medium">Level</th>
                            <th class="px-6 py-4 text-sm font-medium">Tahun Ajar</th>
                            <th class="px-6 py-4 text-sm font-medium">Jurusan</th>
                            <th class="px-6 py-4 text-sm font-medium">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-stone-700 dark:text-gray-300">
                        @forelse ($kelas as $k)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <td class="px-6 py-4 font-medium">{{ $k->nama_kelas }}</td>
                                <td class="px-6 py-4">{{ $k->level_kelas }}</td>
                                <td class="px-6 py-4">{{ $k->tahun_ajar->nama_tahun_ajar }}</td>
                                <td class="px-6 py-4">{{ $k->jurusan->nama_jurusan }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        <a href="{{ route('kelas.edit', $k->id) }}"
                                            class="border bg-stone-800 text-white hover:bg-stone-800 hover:text-white transition rounded-full px-4 py-1.5 text-sm flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" class="size-4">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                            </svg>
                                            Edit
                                        </a>
                                        <button onclick="openDeleteModal({{ $k->id }})"
                                            class="border bg-lime-400 text-stone-800 hover:border-lime-400 hover:text-stone-800 transition rounded-full px-4 py-1.5 text-sm flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" class="size-4">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m6.75 12H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal -->
                            <div id="deleteModal-{{ $k->id }}"
                                class="fixed inset-0 hidden items-center justify-center bg-black/40 backdrop-blur-sm z-50">
                                <div
                                    class="bg-white dark:bg-gray-800 rounded-3xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 w-96 text-center">

                                    <h2 class="text-xl font-semibold text-stone-800 dark:text-white mb-2">
                                        Hapus Data Kelas?
                                    </h2>

                                    <p class="text-sm text-stone-600 dark:text-gray-300 mb-6">
                                        Data yang dihapus tidak bisa dikembalikan.
                                    </p>

                                    <form action="{{ route('kelas.destroy', $k->id) }}" method="POST">
                                        @csrf @method('DELETE')

                                        <div class="flex justify-center gap-3">
                                            <button type="submit"
                                                class="border bg-stone-800 text-white hover:bg-stone-800 hover:text-white transition rounded-full px-4 py-2 text-sm">
                                                Hapus
                                            </button>

                                            <button type="button" onclick="closeDeleteModal({{ $k->id }})"
                                                class="border bg-lime-400 text-stone-800 hover:border-lime-400 hover:text-stone-800 transition rounded-full px-4 py-2 text-sm">
                                                Batal
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-gray-400 py-6">Tidak ada data kelas</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </section>

    <script>
        function openDeleteModal(id) {
            document.getElementById('deleteModal-' + id).classList.remove('hidden');
            document.getElementById('deleteModal-' + id).classList.add('flex');
        }
        function closeDeleteModal(id) {
            document.getElementById('deleteModal-' + id).classList.add('hidden');
        }
    </script>

</x-app-layout>