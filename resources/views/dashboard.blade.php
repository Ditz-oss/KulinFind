<x-layout>
    <section class="relative h-[450px] w-full bg-cover bg-center"
        style="background-image: url('/dist_login/images/bg.png');">
        <div class="absolute inset-0 flex flex-col justify-center items-center text-white text-center px-4">
            <h2 class="text-3xl md:text-4xl font-bold mb-2">Selamat Datang di</h2>
            <h1 class="text-4xl md:text-6xl font-extrabold mb-4">KULINFIND</h1>
            <p class="text-sm md:text-lg max-w-3xl">
                Temukan tempat makan favoritmu dengan mudah dan cepat berdasarkan kategori makanan Halal, Non-Halal,
                atau Vegan.
            </p>
        </div>
    </section>



    <!-- Categories Section Template -->
    <main class="px-6 py-10">
        <!-- Section Template Start -->
        <section class="mb-10">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Restoran Halal</h3>
                <a href="#" class="text-black hover:underline">lihat lainnya ></a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach ($restaurants as $item)
                    <a href="{{ route('restaurant.show', $item->id) }}"
                        class="bg-white p-3 rounded-2xl shadow-md hover:shadow-lg transition block cursor-pointer">

                        <img src="{{ asset('storage/restaurants/' . $item->image) }}"
                            class="rounded-md w-full h-40 object-cover" onerror="this.src='https://placehold.co/400'" />

                        <h4 class="font-semibold mt-2 truncate">{{ $item->name }}</h4>
                        <p class="text-xs text-gray-500">📍 {{ $item->city }}</p>
                    </a>
                @endforeach
            </div>

            <div class="bg-white p-3 rounded-2xl shadow-md shadow hover:shadow-lg transition cursor-pointer">
                <img src="https://placehold.co/400" class="rounded-md w-full h-40 object-cover" />
                <h4 class="font-semibold mt-2">Warung Mufidah</h4>
                <p class="text-xs text-gray-500">📍 Nusa Dua</p>
            </div>
            <div class="bg-white p-3 rounded-2xl shadow-md shadow hover:shadow-lg transition cursor-pointer">
                <img src="https://placehold.co/400" class="rounded-md w-full h-40 object-cover" />
                <h4 class="font-semibold mt-2">Kebuli Ijab Qabul</h4>
                <p class="text-xs text-gray-500">📍 Jimbaran</p>
            </div>
            <div class="bg-white p-3 rounded-2xl shadow-md shadow hover:shadow-lg transition cursor-pointer">
                <img src="https://placehold.co/400" class="rounded-md w-full h-40 object-cover" />
                <h4 class="font-semibold mt-2">Kebuli Ijab Qabul</h4>
                <p class="text-xs text-gray-500">📍 Jimbaran</p>
            </div>
            </div>
        </section>
        <section class="mb-10">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Restoran non-Halal</h3>
                <a href="#" class="text-black hover:underline">lihat lainnya ></a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
                <div class="bg-white p-3 rounded-2xl shadow-md shadow hover:shadow-lg transition cursor-pointer">
                    <img src="https://placehold.co/400" class="rounded-md w-full h-40 object-cover" />
                    <h4 class="font-semibold mt-2">ZCorner Al Fattah</h4>
                    <p class="text-xs text-gray-500">📍 Jimbaran</p>
                </div>
                <div class="bg-white p-3 rounded-2xl shadow-md shadow hover:shadow-lg transition cursor-pointer">
                    <img src="https://placehold.co/400" class="rounded-md w-full h-40 object-cover" />
                    <h4 class="font-semibold mt-2">Warung Mufidah</h4>
                    <p class="text-xs text-gray-500">📍 Nusa Dua</p>
                </div>
                <div class="bg-white p-3 rounded-2xl shadow-md shadow hover:shadow-lg transition cursor-pointer">
                    <img src="https://placehold.co/400" class="rounded-md w-full h-40 object-cover" />
                    <h4 class="font-semibold mt-2">Kebuli Ijab Qabul</h4>
                    <p class="text-xs text-gray-500">📍 Jimbaran</p>
                </div>
                <div class="bg-white p-3 rounded-2xl shadow-md shadow hover:shadow-lg transition cursor-pointer">
                    <img src="https://placehold.co/400" class="rounded-md w-full h-40 object-cover" />
                    <h4 class="font-semibold mt-2">Kebuli Ijab Qabul</h4>
                    <p class="text-xs text-gray-500">📍 Jimbaran</p>

        </section>
        <section class="mb-10">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Restoran Vegan</h3>
                <a href="#" class="text-black hover:underline">lihat lainnya ></a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
                <div class="bg-white p-3 rounded-2xl shadow-md shadow hover:shadow-lg transition cursor-pointer">
                    <img src="https://placehold.co/400" class="rounded-md w-full h-40 object-cover" />
                    <h4 class="font-semibold mt-2">ZCorner Al Fattah</h4>
                    <p class="text-xs text-gray-500">📍 Jimbaran</p>
                </div>
                <div class="bg-white p-3 rounded-2xl shadow-md shadow hover:shadow-lg transition cursor-pointer">
                    <img src="https://placehold.co/400" class="rounded-md w-full h-40 object-cover" />
                    <h4 class="font-semibold mt-2">Warung Mufidah</h4>
                    <p class="text-xs text-gray-500">📍 Nusa Dua</p>
                </div>
                <div class="bg-white p-3 rounded-2xl shadow-md shadow hover:shadow-lg transition cursor-pointer">
                    <img src="https://placehold.co/400" class="rounded-md w-full h-40 object-cover" />
                    <h4 class="font-semibold mt-2">Kebuli Ijab Qabul</h4>
                    <p class="text-xs text-gray-500">📍 Jimbaran</p>
                </div>
                <div class="bg-white p-3 rounded-2xl shadow-md shadow hover:shadow-lg transition cursor-pointer">
                    <img src="https://placehold.co/400" class="rounded-md w-full h-40 object-cover" />
                    <h4 class="font-semibold mt-2">Kebuli Ijab Qabul</h4>
                    <p class="text-xs text-gray-500">📍 Jimbaran</p>
                </div>
            </div>
        </section>
        <!-- Section Template End -->


        <!-- Copy section template untuk Non-Halal & Vegetarian -->
    </main>
</x-layout>
