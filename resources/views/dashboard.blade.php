<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-sm font-bold text-gray-500 uppercase">Total Artikel Edukasi</div>
                    <div class="text-3xl font-extrabold text-gray-800 mt-2">{{ $stats['articles'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 border-l-4 border-rose-500">
                    <div class="text-sm font-bold text-gray-500 uppercase">Skenario Anti-Teror</div>
                    <div class="text-3xl font-extrabold text-gray-800 mt-2">{{ $stats['scenarios'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 border-l-4 border-teal-500">
                    <div class="text-sm font-bold text-gray-500 uppercase">Database Pinjol</div>
                    <div class="text-3xl font-extrabold text-gray-800 mt-2">{{ $stats['pinjol_directories'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 border-l-4 border-indigo-500">
                    <div class="text-sm font-bold text-gray-500 uppercase">Dokumen Hukum</div>
                    <div class="text-3xl font-extrabold text-gray-800 mt-2">{{ $stats['legal_documents'] }}</div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Akses Cepat (Navigasi Admin)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="{{ route('admin.articles.index') }}" class="p-4 border rounded-xl hover:bg-gray-50 flex items-center justify-between transition">
                        <span class="font-bold text-gray-700">Manajemen Artikel</span>
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                    <a href="{{ route('admin.scenarios.index') }}" class="p-4 border rounded-xl hover:bg-gray-50 flex items-center justify-between transition">
                        <span class="font-bold text-gray-700">Manajemen Skenario Teror</span>
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                    <a href="{{ route('admin.pinjol.index') }}" class="p-4 border rounded-xl hover:bg-gray-50 flex items-center justify-between transition">
                        <span class="font-bold text-gray-700">Manajemen Database Pinjol</span>
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                    <a href="{{ route('admin.legal.index') }}" class="p-4 border rounded-xl hover:bg-gray-50 flex items-center justify-between transition">
                        <span class="font-bold text-gray-700">Manajemen Dokumen Hukum</span>
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
