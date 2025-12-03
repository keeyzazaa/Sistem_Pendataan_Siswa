<x-app-form-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Riwayat Kelas Siswa') }}
        </h2>
    </x-slot>

    <section class="bg-gray-100 dark:bg-gray-900 py-8">
        <div class="max-w-6xl mx-auto px-4">

            <!-- Header Page -->
            <div class="flex justify-between items-center mb-6 px-1">
                <h2 class="text-3xl font-bold text-stone-800 mb-1">Detail Siswa</h2>

                <a href="{{ route('siswa.index') }}"
                    class="border border-gray-400 text-stone-800 hover:bg-stone-800 hover:text-white transition-all font-medium rounded-full text-sm px-6 py-2">
                    Kembali
                </a>
            </div>

            <!-- Card Biodata & Card Form Naik Kelas -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                <!-- CARD: Biodata -->
                <div
                    class="bg-white dark:bg-gray-800 rounded-3xl shadow-lg p-8 border border-gray-200 dark:border-gray-700">
                    <h3 class="text-xl font-semibold mb-4 text-stone-800 dark:text-gray-200">Biodata Siswa</h3>

                    <div class="space-y-4 text-sm text-stone-700 dark:text-gray-300">

                        <div class="flex items-center gap-3">
                            <img src="/img/folder.png" class="w-5 h-5" alt="">
                            <p><strong>NISN:</strong> {{ $siswa->nisn }}</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <img src="/img/user (1).png" class="w-5 h-5" alt="">
                            <p><strong>Nama Lengkap:</strong> {{ $siswa->nama_lengkap }}</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <img src="/img/gender-fluid.png" class="w-5 h-5" alt="">
                            <p><strong>Jenis Kelamin:</strong> {{ $siswa->jenis_kelamin }}</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <img src="/img/date-of-birth.png" class="w-5 h-5" alt="">
                            <p><strong>Tanggal Lahir:</strong> {{ $siswa->tanggal_lahir }}</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <img src="/img/maps-and-flags.png" class="w-5 h-5" alt="">
                            <p><strong>Alamat:</strong> {{ $siswa->alamat }}</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <img src="/img/graduation-cap.png" class="w-5 h-5" alt="">
                            <p><strong>Jurusan:</strong> {{ $siswa->jurusan->nama_jurusan ?? '-' }}</p>
                        </div>

                        @php
                            $kelasAktif = $siswa->kelasDetails->where('status', 'aktif')->first();
                        @endphp
                        <div class="flex items-center gap-3">
                            <img src="/img/open-book.png" class="w-5 h-5" alt="">
                            <p><strong>Kelas Saat Ini:</strong> {{ $kelasAktif ? $kelasAktif->kelas->nama_kelas : '—' }}
                            </p>
                        </div>

                    </div>
                </div>

                <!-- CARD: Form Naik Kelas -->
                <div
                    class="bg-white dark:bg-gray-800 rounded-3xl shadow-lg p-8 border border-gray-200 dark:border-gray-700">
                    <h3 class="text-xl font-semibold text-stone-800 dark:text-gray-200">Naik Kelas</h3>
                    <p class="text-sm text-stone-800 dark:text-gray-200 mb-3">-- Pilih kelas dan tahun ajar baru untuk
                        memperbarui status siswa.</p>

                    <form action="{{ route('kelas_detail.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="siswa_id" value="{{ $siswa->id }}">

                        <div class="grid grid-cols-1 gap-6 mb-4">

                            <!-- KELAS BARU -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                                    Kelas Baru
                                </label>
                                <select name="kelas_id" class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 
                                    py-2.5 px-4 text-sm text-gray-800 dark:text-white
                                    focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none" required>
                                    <option value="">Pilih Kelas</option>
                                    @foreach ($kelas as $k)
                                        <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- TAHUN AJAR -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                                    Tahun Ajar
                                </label>
                                <select name="tahun_ajar_id" class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 
                                    py-2.5 px-4 text-sm text-gray-800 dark:text-white
                                    focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none" required>
                                    <option value="">Pilih Tahun Ajar</option>
                                    @foreach ($tahun_ajar as $t)
                                        <option value="{{ $t->id }}">{{ $t->nama_tahun_ajar }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>

                        <button class="w-full border bg-stone-800 text-white hover:bg-stone-800 hover:text-white 
                                   transition rounded-full px-4 py-2 text-sm">
                            Simpan
                        </button>
                    </form>
                </div>

            </div>

            <!-- CARD TABLE RIWAYAT KELAS -->
            <div
                class="bg-white dark:bg-gray-800 rounded-3xl shadow-lg overflow-hidden border border-gray-200 dark:border-gray-700">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 dark:bg-gray-700 text-stone-800 dark:text-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-sm font-medium">Kelas</th>
                            <th class="px-6 py-4 text-sm font-medium">Tahun Ajar</th>
                            <th class="px-6 py-4 text-sm font-medium">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-stone-700 dark:text-gray-300">
                        @php
                            $kelasDetails = $siswa->kelasDetails->sortBy(function ($item) {
                                return $item->status === 'aktif' ? 0 : 1;
                            });
                        @endphp
                        @foreach ($siswa->kelasDetails->sortByDesc('status') as $item)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <td class="px-6 py-4">{{ $item->kelas->nama_kelas }}</td>
                                <td class="px-6 py-4">{{ $item->tahunAjar->nama_tahun_ajar }}</td>
                                <td class="px-6 py-4">
                                    @if ($item->status == 'aktif')
                                        <span class="px-3 py-1 bg-lime-400 text-stone-800 rounded-full text-xs font-semibold">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="px-3 py-1 bg-stone-800 text-white rounded-full text-xs font-semibold">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </section>

</x-app-form-layout>