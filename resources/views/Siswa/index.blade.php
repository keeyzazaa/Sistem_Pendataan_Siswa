<x-app-layout>

    <section class="bg-gray-100 dark:bg-gray-900 py-8">
        <div class="max-w-6xl mx-auto px-4">

            <!-- Header Page -->
            <div class="flex justify-between items-center mb-6 px-1">
                <div>
                    <h2 class="text-3xl font-bold text-stone-800 mb-1">Siswa</h2>
                    <p class="text-sm text-stone-500">Mengelola data siswa seperti identitas, kelas, dan informasi
                        akademik.</p>
                </div>

                <a href="{{ route('siswa.create') }}"
                    class="border border-gray-400 text-stone-800 hover:bg-stone-800 hover:text-white transition-all font-medium rounded-full text-sm px-6 py-2 flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Siswa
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
                        Siswa berhasil ditambahkan!
                    @elseif (session('action') === 'edit')
                        Siswa berhasil diperbarui!
                    @elseif (session('action') === 'hapus')
                        Siswa berhasil dihapus!
                    @endif

                </div>
            @endif

            <!-- Card Filter -->
            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-lg p-6 mb-6">
                <form method="GET" action="{{ route('siswa.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <!-- Cari Nama / NISN -->
                    <div>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama / NISN..."
                            class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none">
                    </div>

                    <!-- Pilih Kelas -->
                    <div>
                        <select name="kelas"
                            class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none">
                            <option value="">Pilih Kelas</option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->id }}" {{ request('kelas') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Pilih Jurusan -->
                    <div>
                        <select name="jurusan"
                            class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none">
                            <option value="">Pilih Jurusan</option>
                            @foreach ($jurusan as $j)
                                <option value="{{ $j->id }}" {{ request('jurusan') == $j->id ? 'selected' : '' }}>
                                    {{ $j->nama_jurusan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-2 items-center justify-end">
                        <button
                            class="border bg-stone-800 text-white hover:bg-stone-800 hover:text-white transition rounded-full px-4 py-2 text-sm flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 8.25H7.5a2.25 2.25 0 0 0-2.25 2.25v9a2.25 2.25 0 0 0 2.25 2.25h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25H15M9 12l3 3m0 0 3-3m-3 3V2.25" />
                            </svg>
                            Terapkan
                        </button>

                        <a href="{{ route('siswa.index') }}"
                            class="border bg-lime-400 text-stone-800 hover:border-lime-400 hover:text-stone-800 transition rounded-full px-4 py-2 text-sm flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </svg>
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Table Card -->
            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-lg overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-stone-800 dark:text-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-sm font-medium">NISN</th>
                            <th class="px-6 py-4 text-sm font-medium">Nama</th>
                            <th class="px-6 py-4 text-sm font-medium">Jurusan</th>
                            <th class="px-6 py-4 text-sm font-medium">Kelas</th>
                            <th class="px-6 py-4 text-sm font-medium">Tahun Ajar</th>
                            <th class="px-6 py-4 text-sm font-medium">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-stone-700 dark:text-gray-300">
                        @forelse ($siswa as $s)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <td class="px-6 py-4">{{ $s->nisn }}</td>
                                <td class="px-6 py-4">{{ $s->nama_lengkap }}</td>
                                <td class="px-6 py-4">{{ $s->jurusan->nama_jurusan ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $s->kelas->nama_kelas ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $s->tahunAjar->nama_tahun_ajar ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        <a href="{{ route('siswa.riwayatKelas', $s->id) }}"
                                            class="border bg-lime-400 text-stone-800 hover:border-lime-400 hover:text-stone-800 transition rounded-full px-4 py-1.5 text-sm flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" class="size-4">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.231 13.481L15 17.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v16.5c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Zm3.75 11.625a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                            </svg>
                                            Detail
                                        </a>
                                        <a href="{{ route('siswa.edit', $s->id) }}"
                                            class="border bg-stone-800 text-white hover:bg-stone-800 hover:text-white transition rounded-full px-4 py-1.5 text-sm flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" class="size-4">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                            </svg>
                                            Edit
                                        </a>
                                        <button onclick="openDeleteModal({{ $s->id }})"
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
                                <td colspan="5" class="text-center text-gray-400 py-6">Tidak ada data siswa</td>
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