<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">
        <div
            class="w-full max-w-4xl bg-white rounded-3xl shadow-xl overflow-hidden flex flex-col md:flex-row max-h-[480px]">

            {{-- LEFT SIDE - Image --}}
            <div class="hidden md:flex md:w-1/2">
                <img src="/img/ChatGPT Image Nov 20, 2025, 02_47_38 PM.png" alt="Login Background"
                    class="w-full h-full object-cover">
            </div>

            {{-- RIGHT SIDE - Login Form --}}
            <div class="w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
                <div class="mb-4">
                    <div class="text-stone-800 text-3xl font-bold">*</div>
                    <h2 class="text-2xl font-bold mt-2">Login</h2>
                    <p class="mt-2 text-gray-600 text-sm">
                        Sistem pengelolaan data siswa, kelas, tahun ajar, jurusan, dan master user.
                    </p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="mb-4">
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" type="email" name="email" autocomplete="new-email" class="mt-2 w-full rounded-3xl border border-stone-300 px-4 py-2.5 text-sm
                        focus:border-stone-800 focus:ring-1 focus:ring-stone-800 bg-white" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    {{-- Password --}}
                    <div class="mb-4">
                        <x-input-label for="password" :value="__('Password')" />
                        <x-text-input id="password" type="password" name="password" autocomplete="new-email" class="mt-2 w-full rounded-3xl border border-stone-300 px-4 py-2.5 text-sm
                        focus:border-stone-800 focus:ring-1 focus:ring-stone-800 bg-white" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    {{-- Button --}}
                    <div class="mb-4">
                        <button class="w-full py-2 rounded-lg text-white font-semibold transition
                            bg-stone-800 hover:bg-stone-700">
                            {{ __('Log in') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>