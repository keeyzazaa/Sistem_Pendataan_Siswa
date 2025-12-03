<x-app-form-layout title="Edit Siswa">

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Siswa') }}
        </h2>
    </x-slot>

    <section class="bg-gray-100 dark:bg-gray-900 py-8">
        <div class="max-w-2xl mx-auto px-4">

            <div class="flex justify-between items-center mb-6 px-1">
                    <h2 class="text-3xl font-bold text-stone-800 mb-1">Edit Siswa</h2>
                <a href="{{ route('siswa.index') }}"
                    class="border border-gray-400 text-stone-800 hover:bg-stone-800 hover:text-white transition rounded-full px-4 py-2 text-sm">
                    Kembali
                </a>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-lg p-8 border border-gray-200 dark:border-gray-700">

                @if ($errors->any())
                    <div class="text-red-600 mb-4">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-6">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">NISN</label>
                                <input type="number" name="nisn" value="{{ $siswa->nisn }}"
                                    class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none"
                                    required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" value="{{ $siswa->nama_lengkap }}"
                                    class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none"
                                    required>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Jenis Kelamin</label>
                                <select name="jenis_kelamin"
                                    class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none"
                                    required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="laki-laki" {{ $siswa->jenis_kelamin == 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="perempuan" {{ $siswa->jenis_kelamin == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" value="{{ $siswa->tanggal_lahir }}"
                                    class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none"
                                    required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Alamat</label>
                            <input type="text" name="alamat" value="{{ $siswa->alamat }}"
                                class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none"
                                required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Jurusan</label>
                                <select name="jurusan_id"
                                    class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none"
                                    required>
                                    <option value="">Pilih Jurusan</option>
                                    @foreach ($jurusan as $j)
                                        <option value="{{ $j->id }}" {{ $siswa->jurusan_id == $j->id ? 'selected' : '' }}>{{ $j->nama_jurusan }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Kelas</label>
                                <select name="kelas_id"
                                    class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none"
                                    required>
                                    <option value="">Pilih Kelas</option>
                                    @foreach ($kelas as $k)
                                        <option value="{{ $k->id }}" {{ $siswa->kelas_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Tahun Ajar</label>
                                <select name="tahun_ajar_id"
                                    class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none"
                                    required>
                                    <option value="">Pilih Tahun Ajar</option>
                                    @foreach ($tahun_ajar as $t)
                                        <option value="{{ $t->id }}" {{ $siswa->tahun_ajar_id == $t->id ? 'selected' : '' }}>{{ $t->nama_tahun_ajar }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end gap-4">
                        <button type="submit"
                            class="w-full border bg-stone-800 text-white hover:bg-stone-800 hover:text-white transition rounded-full px-4 py-2 text-sm">
                            Update
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </section>

</x-app-form-layout>
