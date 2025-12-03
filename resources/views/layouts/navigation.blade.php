<nav x-data="{ open: false }" class="bg-white border-r rounded-3xl border-gray-200 h-screen w-60 fixed m-2">

    {{-- LOGO & COMPANY --}}
    <div class="flex items-center space-x-2 px-6 py-6 border-b">
        <img src="/img/ChatGPT_Image_Dec_1__2025__10_08_16_AM-removebg-preview.png" alt="Logo" class="w-10 h-10">
        <span class="text-xl font-semibold text-gray-800">NeoEdu Portal</span>
    </div>

    {{-- USER PROFILE (TOP SECTION) --}}
    <div x-data="{ openProfile: false }" class="px-4 py-2 border-b">
        <button @click="openProfile = !openProfile"
            class="w-full flex items-center justify-between p-2 rounded-xl transition">

            {{-- LEFT: Avatar + Name + Email --}}
            <div class="flex items-center gap-3">
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=a3e635&color=1C1917&rounded=true"
                    class="w-10 h-10 rounded-full">

                <div class="text-left">
                    <p class="font-semibold text-gray-800 leading-tight">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="text-sm text-gray-500 leading-tight">
                        {{ Auth::user()->email }}
                    </p>
                </div>
            </div>

            {{-- RIGHT: Dropdown Icon --}}
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke-width="1.5" stroke="currentColor" class="size-5 text-gray-600 transition"
                :class="{ 'rotate-180': openProfile }">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
        </button>

        {{-- DROPDOWN MENU --}}
        <div x-show="openProfile" x-transition class="mt-2 bg-white shadow rounded-xl overflow-hidden">
            <a href="{{ route('profile.edit') }}"
                class="flex items-center gap-2 px-4 py-2 hover:bg-gray-100 text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.5" stroke="currentColor" class="size-5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a8.986 8.986 0 0115 0" />
                </svg>
                Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full flex items-center gap-2 px-4 py-2 hover:bg-gray-100 text-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l3 3m0 0l-3 3m3-3H3" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div>

    {{-- MENU NAVIGATION --}}
    <div class="mt-4 flex flex-col space-y-0.5 text-gray-600">

        <x-nav-link :href="route('dashboard.index')" :active="request()->routeIs('dashboard.*')" class="flex items-center gap-3 px-6 py-2 rounded-xl transition 
            {{ request()->routeIs('dashboard') ? 'bg-white shadow text-gray-900 px-3' : 'hover:bg-gray-100' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504 1.125 1.125 1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
            Dashboard
        </x-nav-link>

        <x-nav-link :href="route('tahun_ajar.index')" :active="request()->routeIs('tahun_ajar.*')" class="flex items-center gap-3 px-6 py-2 rounded-xl transition 
            {{ request()->routeIs('tahun_ajar.*') ? 'bg-white shadow text-gray-900' : 'hover:bg-gray-100' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
            Tahun Ajar
        </x-nav-link>

        <x-nav-link :href="route('jurusan.index')" :active="request()->routeIs('jurusan.*')" class="flex items-center gap-3 px-6 py-2 rounded-xl transition 
            {{ request()->routeIs('jurusan.*') ? 'bg-white shadow text-gray-900' : 'hover:bg-gray-100' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
            </svg>
            Jurusan
        </x-nav-link>

        <x-nav-link :href="route('kelas.index')" :active="request()->routeIs('kelas.*')" class="flex items-center gap-3 px-6 py-2 rounded-xl transition 
            {{ request()->routeIs('kelas.*') ? 'bg-white shadow text-gray-900' : 'hover:bg-gray-100' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />
            </svg>
            Kelas
        </x-nav-link>

        <x-nav-link :href="route('siswa.index')" :active="request()->routeIs('siswa.*')" class="flex items-center gap-3 px-6 py-2 rounded-xl transition 
            {{ request()->routeIs('siswa.*') ? 'bg-white shadow text-gray-900' : 'hover:bg-gray-100' }}">

            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
            </svg>
            Siswa
        </x-nav-link>

        <x-nav-link :href="route('user_management.index')" :active="request()->routeIs('user_management.*')" class="flex items-center gap-3 px-6 py-2 rounded-xl transition 
            {{ request()->routeIs('user_management.*') ? 'bg-white shadow text-gray-900' : 'hover:bg-gray-100' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
            </svg>
            User Management
        </x-nav-link>
    </div>

</nav>
