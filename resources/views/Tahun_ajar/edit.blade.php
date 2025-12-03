<x-app-form-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Tahun Ajar') }}
        </h2>
    </x-slot>

    <section class="bg-gray-100 dark:bg-gray-900 min-h-screen flex items-center justify-center py-8">
        <div class="max-w-md w-full mx-auto px-4">

            <!-- Header Page -->
            <div class="flex justify-between items-center mb-6 px-1">
                    <h2 class="text-3xl font-bold text-stone-800 mb-1">Edit Tahun Ajar</h2>

                <a href="{{ route('tahun_ajar.index') }}"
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

                <form action="{{ route('tahun_ajar.update', $tahun_ajar->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Kode Tahun Ajar</label>
                        <input type="text" id="kode_tahun_ajar" name="kode_tahun_ajar"
                            class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none"
                            value="{{ old('kode_tahun_ajar', $tahun_ajar->kode_tahun_ajar) }}" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Nama Tahun Ajar</label>
                        <input type="text" id="nama_tahun_ajar" name="nama_tahun_ajar"
                            class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 focus:border-stone-600 outline-none"
                            value="{{ old('nama_tahun_ajar', $tahun_ajar->nama_tahun_ajar) }}" required>
                    </div>

                    <button type="submit"
                        class="w-full border bg-stone-800 text-white transition hover:bg-stone-800 hover:text-white rounded-full px-4 py-2 text-sm">
                        Update
                    </button>
                </form>
            </div>

        </div>
    </section>
</x-app-form-layout>
