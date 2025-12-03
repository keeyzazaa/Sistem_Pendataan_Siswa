<x-app-form-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Kelas') }}
        </h2>
    </x-slot>

    <section class="bg-gray-100 dark:bg-gray-900 py-8">
        <div class="max-w-md mx-auto px-4">

            <!-- Header Page -->
            <div class="flex justify-between items-center mb-6 px-1">
                <h2 class="text-3xl font-bold text-stone-800 mb-1">Tambah Kelas</h2>

                <a href="{{ route('kelas.index') }}"
                    class="border border-gray-400 text-stone-800 hover:bg-stone-800 hover:text-white transition rounded-full px-6 py-2 text-sm">
                    Kembali
                </a>
            </div>

            <!-- Form Card -->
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

                <form action="{{ route('kelas.store') }}" method="POST">
                    @csrf

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Nama Kelas</label>
                        <input type="text" name="nama_kelas"
                            class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none"
                            required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Level Kelas</label>
                        <input type="number" name="level_kelas"
                            class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none"
                            required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Tahun Ajar</label>
                        <select name="tahun_ajar_id"
                            class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none"
                            required>
                            <option value="">-- Pilih Tahun Ajar --</option>
                            @foreach ($tahun_ajar as $t)
                                <option value="{{ $t->id }}">{{ $t->nama_tahun_ajar }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- <div x-data="{ open: false, selectedText: '', selectedValue: '' }" class="mb-6 relative">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                            Tahun Ajar
                        </label>

                        <div @click="open = !open"
                            class="mt-2 w-full flex items-center justify-between rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm cursor-pointer">
                            <span x-text="selectedText || '-- Pilih Tahun Ajar --'"
                                class="text-gray-700 dark:text-gray-200"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>

                        <input type="hidden" name="tahun_ajar_id" x-model="selectedValue">

                        <div x-show="open" @click.outside="open = false" x-transition
                            class="absolute mt-2 w-full bg-white rounded-xl shadow border border-gray-200 overflow-hidden z-20">
                            @foreach ($tahun_ajar as $t)
                                <div @click="selectedText = '{{ $t->nama_tahun_ajar }}'; selectedValue = '{{ $t->id }}'; open = false;"
                                    class="flex items-center gap-2 px-4 py-2 cursor-pointer hover:bg-gray-100 text-gray-700">
                                    {{ $t->nama_tahun_ajar }}
                                </div>
                            @endforeach
                        </div>
                    </div> -->

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Jurusan</label>
                        <select name="jurusan_id"
                            class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none"
                            required>
                            <option value="">-- Pilih Jurusan --</option>
                            @foreach ($jurusan as $j)
                                <option value="{{ $j->id }}">{{ $j->nama_jurusan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit"
                        class="w-full border bg-stone-800 text-white hover:bg-stone-800 hover:text-white transition rounded-full px-4 py-2 text-sm">
                        Simpan
                    </button>
                </form>
            </div>

        </div>
    </section>

</x-app-form-layout>

