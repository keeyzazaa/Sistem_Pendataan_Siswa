<x-app-form-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah User') }}
        </h2>
    </x-slot>

    <section class="bg-gray-100 dark:bg-gray-900 min-h-screen flex items-center justify-center py-8">
        <div class="max-w-md w-full mx-auto px-4">

            <!-- Header Page -->
            <div class="flex justify-between items-center mb-6 px-1">
                <h2 class="text-3xl font-bold text-stone-800 mb-1">Tambah User</h2>

                <a href="{{ route('user_management.index') }}"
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

                <form action="{{ route('user_management.store') }}" method="POST">
                    @csrf

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Nama User</label>
                        <input type="text" name="name"
                            class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 outline-none"
                            required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Email</label>
                        <input type="email" name="email"
                            class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 outline-none"
                            required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Password</label>
                        <input type="password" name="password"
                            class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 outline-none"
                            required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Role</label>
                        <select name="role"
                            class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 outline-none"
                            required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>
                    </div>

                    <button type="submit"
                        class="w-full border bg-stone-800 text-white hover:bg-stone-800 transition rounded-full px-4 py-2 text-sm">
                        Simpan
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-app-form-layout>
