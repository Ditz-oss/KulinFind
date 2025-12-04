<nav class="bg-[#EDE4E4] sticky top-0 z-50 shadow-md" x-data="{ isOpen: false }">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center">
                <div class="shrink-0">
                    <img src="{{ asset('dist_login/images/logo.png') }}" alt="Your Company" class="size-18" />
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <!-- Current: "bg0 text-white", Default: "text-gray-300 hover:bg-white/5 hover:text-white" -->

                        <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
                        <x-nav-link href="/transaksi" :active="request()->is('transaksi*')">Transaksi</x-nav-link>
                        <x-nav-link href="about" :active="request()->is('about')">Tentang Kami</x-nav-link>
                        <div class="relative">
                            <input type="text" name="search" placeholder="Search..."
                                class="w-160 rounded-lg border border-gray-300 px-3 py-1.5 text-sm focus:ring-2 focus:ring-black focus:outline-none">
                            <svg class="size-5 absolute right-2 top-1/2 -translate-y-1/2 text-gray-400"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1 0 9.75 17.25a7.5 7.5 0 0 0 6.9-3.6z" />
                            </svg>
                        </div>

                    </div>
                </div>
            </div>
            <div class="hidden md:block">
                <div class="flex items-center gap-6">
                    <!-- FILTER DROPDOWN -->
                    <div x-data="{ openFilter: false }" class="relative">
                        <!-- Tombol Icon Filter -->
                        <button @click="openFilter = !openFilter"
                            class="relative rounded-full p-1 text-gray-500 hover:text-black">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.5" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                            </svg>
                        </button>

                        <!-- Dropdown -->
                        <div x-show="openFilter" @click.outside="openFilter = false" x-transition
                            class="absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded-lg shadow-lg p-3 z-50">

                            <button
                                class="w-full px-3 py-2 rounded-md bg-green-100 hover:bg-green-200 text-sm font-medium text-green-700">
                                Halal
                            </button>

                            <button
                                class="w-full px-3 py-2 rounded-md bg-red-100 hover:bg-red-200 text-sm font-medium text-red-700 mt-2">
                                Non Halal
                            </button>

                            <button
                                class="w-full px-3 py-2 rounded-md bg-yellow-100 hover:bg-yellow-200 text-sm font-medium text-yellow-700 mt-2">
                                Vegan
                            </button>
                        </div>
                    </div>

                    <!-- LOGIN / PROFILE -->
                    <div class="flex items-center">
                        @guest
                            <!-- Jika belum login -->
                            <a href="/login"
                                class="rounded-md bg-[#EC2322] text-white px-4 py-2 text-sm hover:bg-[#c51c1b] transition">
                                Login
                            </a>

                        @endguest

                        @auth
                            <!-- Jika sudah login -->
                            <a href="/profile">
                                <img src="{{ Auth::user()->avatar ?? asset('dist_login/images/profil.png') }}"
                                    class="size-6  rounded-full border border-gray-300 hover:ring-2 hover:ring-black" />
                            </a>
                        @endauth
                    </div>

                </div>
            </div>
            <div class="-mr-2 flex md:hidden">
                <!-- Mobile menu button -->
                <button type="button" @click = "isOpen = !isOpen" command="--toggle" commandfor="mobile-menu"
                    class="relative inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-white/5 hover:text-white focus:outline-2 focus:outline-offset-2 focus:outline-indigo-500">
                    <span class="absolute -inset-0.5"></span>
                    <span class="sr-only">Open main menu</span>

                    <!-- Ikon hamburger (tampil saat menu tertutup) -->
                    <svg :class="{ 'hidden': isOpen, 'block': !isOpen }" class="block h-6 w-6" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>

                    <!-- Ikon silang (tampil saat menu terbuka) -->
                    <svg x-show="isOpen" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5" aria-hidden="true">
                        <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>

                </button>
            </div>
        </div>
    </div>

    <el-disclosure id="mobile-menu" x-show="isOpen" class="block md:hidden">
        <div class="space-y-1 px-2 pt-2 pb-3 sm:px-3">
            <!-- Current: "bg-gray-950/50 text-white", Default: "text-gray-300 hover:bg-white/5 hover:text-white" -->
            <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
            <x-nav-link href="posts" :active="request()->is('transaksi')">Blog</x-nav-link>
            <x-nav-link href="about" :active="request()->is('about')">About</x-nav-link>
            <x-nav-link href="contact" :active="request()->is('contact')">Contact</x-nav-link>
        </div>
        <div class="border-t border-white/10 pt-4 pb-3">
            <div class="flex items-center px-5">
                <div class="shrink-0">
                    <img src="img/ditz.jpg" alt=""
                        class="size-10 rounded-full outline -outline-offset-1 outline-white/10" />
                </div>
                <div class="ml-3">
                    <div class="text-base/5 font-medium text-white">Aditya Widnyana Putra</div>
                    <div class="text-sm font-medium text-gray-400">adityaputra@gmail.com</div>
                </div>
                <button type="button"
                    class="relative ml-auto shrink-0 rounded-full p-1 text-gray-400 hover:text-white focus:outline-2 focus:outline-offset-2 focus:outline-indigo-500">
                    <span class="absolute -inset-1.5"></span>
                    <span class="sr-only">View notifications</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon"
                        aria-hidden="true" class="size-6">
                        <path
                            d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>
            <div class="mt-3 space-y-1 px-2">
                <a href="#"
                    class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-white/5 hover:text-white">Your
                    profile</a>
                <a href="#"
                    class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-white/5 hover:text-white">Settings</a>
                <a href="#"
                    class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-white/5 hover:text-white">Sign
                    out</a>
            </div>
        </div>
    </el-disclosure>
</nav>
