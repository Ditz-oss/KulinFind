<x-layout>
    <x-slot:title>Profile</x-slot:title>

    <div class="w-full min-h-screen bg-[#F7F2F2] pt-10 pb-20">

        <!-- Container Card -->
        <div class="max-w-5xl mx-auto bg-[#EDE4E4] rounded-3xl shadow-sm p-8">

            <!-- Header Profile -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <!-- Avatar -->
                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-black" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"/>
                        </svg>
                    </div>

                    <div>
                        <h1 class="text-2xl font-semibold">Hallo, {{ Auth::user()->username }}</h1>
                        <a href="#" class="text-sm underline text-gray-700">✎ edit profile</a>
                    </div>
                </div>

                <!-- Logout Button -->
                <form action="/logout" method="POST">
                    @csrf
                    <button class="bg-red-500 px-6 py-2 rounded-lg text-white font-semibold hover:bg-red-600">
                        LOGOUT
                    </button>
                </form>
            </div>

            <!-- Divider -->
            <div class="w-full border-t border-gray-500 mt-6 mb-6"></div>

            <!-- User Info -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-lg">
                <div>
                    <p class="text-gray-700 font-medium">Username</p>
                    <p class="font-semibold">{{ Auth::user()->username }}</p>
                </div>

                <div>
                    <p class="text-gray-700 font-medium">No. HP</p>
                    <p class="font-semibold">{{ Auth::user()->no_hp }}</p>
                </div>

                <div>
                    <p class="text-gray-700 font-medium">Email</p>
                    <p class="font-semibold">{{ Auth::user()->email }}</p>
                </div>
            </div>

        </div>


        <!-- CTA: Daftar Restoran -->
        <div class="max-w-5xl mx-auto mt-14 text-center">
            <p class="text-xl mb-6 font-medium">Kamu punya Restoran? Ayo daftarkan Restoranmu</p>

            <a href="/restoran/daftar" 
               class="bg-[#1A1648] text-white px-12 py-4 text-lg rounded-xl shadow-lg inline-block hover:bg-[#141136]">
                Daftar Restoran
            </a>
        </div>
    </div>
</x-layout>
