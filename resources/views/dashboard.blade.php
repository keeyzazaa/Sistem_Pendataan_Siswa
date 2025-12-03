<x-app-layout>

    <div class="px-6 pt-6">
        <h2 class="text-3xl font-bold text-stone-800 mb-1">Dashboard</h2>
        <p class="text-sm text-stone-500">Menampilkan ringkasan data dan informasi utama sistem secara cepat dan
            informatif.</p>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        <!-- Total Tahun Ajar -->
        <div class="bg-white rounded-2xl shadow-md p-6 relative">

            <!-- Icon bubble -->
            <div class="absolute top-4 left-4">
                <div class="bg-lime-400 p-2 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>

                </div>
            </div>

            <!-- Arrow icon -->
            <div class="absolute top-4 right-4 text-stone-800">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M17 7l-10 10M17 17V7H7" />
                </svg>
            </div>

            <div class="text-3xl font-bold text-stone-800 mt-10">{{ $totalTahunAjar }}</div>
            <div class="text-stone-500 text-sm">Total Tahun Ajar</div>
        </div>

        <!-- Total Jurusan -->
        <div class="bg-white rounded-2xl shadow-md p-6 relative">
            <div class="absolute top-4 left-4">
                <div class="bg-lime-400 p-2 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                    </svg>

                </div>
            </div>

            <div class="absolute top-4 right-4 text-stone-800">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M17 7l-10 10M17 17V7H7" />
                </svg>
            </div>

            <div class="text-3xl font-bold text-stone-800 mt-10">{{ $totalJurusan }}</div>
            <div class="text-stone-500 text-sm">Total Jurusan</div>
        </div>

        <!-- Total Kelas -->
        <div class="bg-white rounded-2xl shadow-md p-6 relative">
            <div class="absolute top-4 left-4">
                <div class="bg-lime-400 p-2 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />
                    </svg>

                </div>
            </div>

            <div class="absolute top-4 right-4 text-stone-800">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M17 7l-10 10M17 17V7H7" />
                </svg>
            </div>

            <div class="text-3xl font-bold text-stone-800 mt-10">{{ $totalKelas }}</div>
            <div class="text-stone-500 text-sm">Total Kelas</div>
        </div>

        <!-- Total Siswa -->
        <div class="bg-white rounded-2xl shadow-md p-6 relative">
            <div class="absolute top-4 left-4">
                <div class="bg-lime-400 p-2 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>

                </div>
            </div>

            <div class="absolute top-4 right-4 text-stone-800">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M17 7l-10 10M17 17V7H7" />
                </svg>
            </div>

            <div class="text-3xl font-bold text-stone-800 mt-10">{{ $totalSiswa }}</div>
            <div class="text-stone-500 text-sm">Total Siswa</div>
        </div>

    </div>

    <!-- Tabel Siswa Baru -->
    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-lg overflow-hidden mt-5">

        <table class="w-full text-left">
            <thead class="bg-gray-50 dark:bg-gray-700 text-stone-800 dark:text-gray-200">
                <tr>
                    <th class="px-6 py-4 text-sm font-medium">NISN</th>
                    <th class="px-6 py-4 text-sm font-medium">Nama</th>
                    <th class="px-6 py-4 text-sm font-medium">Jurusan</th>
                    <th class="px-6 py-4 text-sm font-medium">Kelas</th>
                    <th class="px-6 py-4 text-sm font-medium">Tahun Ajar</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-stone-700 dark:text-gray-300">
                @forelse ($siswaBaru as $s)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <td class="px-6 py-4">{{ $s->nisn }}</td>
                        <td class="px-6 py-4">{{ $s->nama_lengkap }}</td>
                        <td class="px-6 py-4">{{ $s->jurusan->nama_jurusan ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $s->kelas->nama_kelas ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $s->tahunAjar->nama_tahun_ajar ?? '-' }}</td>
                    </tr>

                    <!-- Modal -->
                    <div id="deleteModal-{{ $s->id }}"
                        class="fixed inset-0 hidden items-center justify-center bg-black/40 backdrop-blur-sm z-50">
                        <div
                            class="bg-white dark:bg-gray-800 rounded-3xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 w-96 text-center">

                            <h2 class="text-xl font-semibold text-stone-800 dark:text-white mb-2">
                                Hapus Data Siswa?
                            </h2>

                            <p class="text-sm text-stone-600 dark:text-gray-300 mb-6">
                                Data yang dihapus tidak bisa dikembalikan.
                            </p>

                            <form action="{{ route('siswa.destroy', $s->id) }}" method="POST">
                                @csrf @method('DELETE')

                                <div class="flex justify-center gap-3">
                                    <button type="submit"
                                        class="border bg-stone-800 text-white hover:bg-stone-800 hover:text-white transition rounded-full px-4 py-2 text-sm">
                                        Hapus
                                    </button>

                                    <button type="button" onclick="closeDeleteModal({{ $s->id }})"
                                        class="border bg-lime-400 text-stone-800 hover:border-lime-400 hover:text-stone-800 transition rounded-full px-4 py-2 text-sm">
                                        Batal
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-gray-400 py-6">
                            Tidak ada siswa baru ditambahkan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </div>

    <script>
        function openDeleteModal(id) {
            document.getElementById('deleteModal-' + id).classList.remove('hidden');
        }
        function closeDeleteModal(id) {
            document.getElementById('deleteModal-' + id).classList.add('hidden');
        }
    </script>


</x-app-layout>