<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edukasi & Solusi Pinjol - Benteng Warga</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-slate-50 text-slate-800">
    <!-- Navbar -->
    <nav class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="text-xl font-bold text-slate-800">🛡️ Benteng Warga</a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="/" class="text-slate-600 hover:text-slate-900 font-semibold">Beranda</a>
                    <a href="{{ route('edukasi') }}" class="text-teal-600 font-bold">Portal Edukasi</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 mb-4">Portal Edukasi & Solusi Krisis</h1>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto">Pelajari cara menghindari jebakan pinjaman online ilegal dan dapatkan solusi langkah demi langkah untuk menghadapi teror Debt Collector.</p>
        </div>

        <!-- Filter Tabs -->
        <div class="flex justify-center space-x-4 mb-12">
            <a href="{{ route('edukasi') }}" class="px-6 py-2 rounded-full font-bold {{ !$kategori ? 'bg-slate-800 text-white' : 'bg-slate-200 text-slate-700 hover:bg-slate-300' }}">Semua Artikel</a>
            <a href="{{ route('edukasi', ['kategori' => 'preventive']) }}" class="px-6 py-2 rounded-full font-bold {{ $kategori === 'preventive' ? 'bg-teal-600 text-white' : 'bg-teal-100 text-teal-800 hover:bg-teal-200' }}">Pencegahan (Preventive)</a>
            <a href="{{ route('edukasi', ['kategori' => 'curative']) }}" class="px-6 py-2 rounded-full font-bold {{ $kategori === 'curative' ? 'bg-rose-600 text-white' : 'bg-rose-100 text-rose-800 hover:bg-rose-200' }}">Krisis (Curative)</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($articles as $article)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-md transition flex flex-col">
                    <div class="p-6 flex-1">
                        <div class="mb-4 flex items-center justify-between">
                            <span class="px-3 py-1 text-xs font-bold rounded-full {{ $article->category === 'preventive' ? 'bg-teal-100 text-teal-800' : 'bg-rose-100 text-rose-800' }}">
                                {{ ucfirst($article->category) }}
                            </span>
                            <span class="text-xs text-slate-500">{{ $article->published_at->format('d M Y') }}</span>
                        </div>
                        <h2 class="text-xl font-bold text-slate-900 mb-2 leading-tight">
                            <a href="{{ route('edukasi.show', $article->slug) }}" class="hover:text-teal-600 transition">{{ $article->title }}</a>
                        </h2>
                        <p class="text-slate-600 text-sm line-clamp-3">
                            {{ Str::limit(strip_tags($article->content), 120) }}
                        </p>
                    </div>
                    <div class="p-6 border-t border-slate-100">
                        <a href="{{ route('edukasi.show', $article->slug) }}" class="text-teal-600 font-bold hover:text-teal-800 flex items-center">
                            Baca Selengkapnya
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-slate-200">
                    <svg class="w-16 h-16 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5L18.5 7H20"></path></svg>
                    <h3 class="text-xl font-bold text-slate-700 mb-2">Belum Ada Artikel</h3>
                    <p class="text-slate-500">Artikel edukasi untuk kategori ini akan segera hadir.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $articles->links() }}
        </div>
    </main>

    <footer class="bg-slate-800 text-slate-300 py-12 text-center mt-24">
        <p>&copy; 2026 Benteng Warga. Lindungi diri dari Pinjol Ilegal.</p>
    </footer>
</body>
</html>
