<x-layout>

<div class="w-full">

    {{-- TAB MENU --}}
    <div class="flex justify-around bg-[#EDE4E4] py-4 rounded-full mt-6 text-center font-semibold">

        <a 
            href="/transaksi"
            class="px-6 py-2 rounded-full 
            {{ $activeTab === 'semua' ? 'border-b-4 border-[#1D1742]' : '' }}">
            Semua
        </a>

        <a 
            href="/transaksi/belum-dibayar"
            class="px-6 py-2 rounded-full
            {{ $activeTab === 'belum' ? 'border-b-4 border-[#1D1742]' : '' }}">
            Belum Dibayar
        </a>

        <a 
            href="/transaksi/aktif"
            class="px-6 py-2 rounded-full
            {{ $activeTab === 'aktif' ? 'border-b-4 border-[#1D1742]' : '' }}">
            Transaksi Aktif
        </a>

        <a 
            href="/transaksi/riwayat"
            class="px-6 py-2 rounded-full
            {{ $activeTab === 'riwayat' ? 'border-b-4 border-[#1D1742]' : '' }}">
            Riwayat Transaksi
        </a>

    </div>

    {{-- CONTENT UTAMA --}}
    <div class="mt-8 bg-[#F0E4E4] rounded-3xl p-6">

        @if ($activeTab === 'semua')
            <h2 class="text-xl font-semibold mb-4">Semua Transaksi</h2>
            @include('transaksi.table')
        @endif

        @if ($activeTab === 'belum')
            <h2 class="text-xl font-semibold mb-4">Transaksi Belum Dibayar</h2>
            @include('transaksi.table')
        @endif

        @if ($activeTab === 'aktif')
            <h2 class="text-xl font-semibold mb-4">Transaksi Aktif</h2>
            @include('transaksi.table')
        @endif

        @if ($activeTab === 'riwayat')
            <h2 class="text-xl font-semibold mb-4">Riwayat Transaksi</h2>
            @include('transaksi.table')
        @endif

    </div>

</div>

</x-layout>
