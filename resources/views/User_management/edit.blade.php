<x-app-form-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit User') }}
        </h2>
    </x-slot>

    <section class="bg-gray-100 dark:bg-gray-900 min-h-screen flex items-center justify-center py-8">
        <div class="max-w-md w-full mx-auto px-4">

            <!-- Header Page -->
            <div class="flex justify-between items-center mb-6 px-1">
                    <h2 class="text-3xl font-bold text-stone-800 mb-1">Edit User</h2>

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

                <form action="{{ route('user_management.update', $user_management->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Nama</label>
                        <input type="text" name="name"
                            class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 outline-none"
                            value="{{ old('name', $user_management->name) }}" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Email</label>
                        <input type="email" name="email"
                            class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 outline-none"
                            value="{{ old('email', $user_management->email) }}" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Password (isi jika ingin ganti)</label>
                        <input type="password" name="password"
                            class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 outline-none">
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Role</label>
                        <select name="role"
                            class="mt-2 w-full rounded-3xl dark:bg-gray-700 border border-gray-300 dark:border-gray-600 py-2.5 px-4 text-sm focus:ring-2 focus:ring-stone-600 outline-none">
                            <option value="admin" {{ $user_management->role == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="user" {{ $user_management->role == 'user' ? 'selected' : '' }}>User</option>
                        </select>
                    </div>

                    <button type="submit"
                        class="w-full border bg-stone-800 text-white transition hover:bg-stone-800 rounded-full px-4 py-2 text-sm">
                        Update
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-app-form-layout>
