<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $article->meta_title ?? $article->title }} - Benteng Warga</title>
    <meta name="description" content="{{ $article->meta_description }}">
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

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8">
            <a href="{{ route('edukasi') }}" class="text-teal-600 font-semibold hover:text-teal-800 flex items-center mb-6">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali ke Portal Edukasi
            </a>
            
            <div class="flex items-center space-x-4 mb-6">
                <span class="px-4 py-1 text-sm font-bold rounded-full {{ $article->category === 'preventive' ? 'bg-teal-100 text-teal-800' : 'bg-rose-100 text-rose-800' }}">
                    {{ ucfirst($article->category) }}
                </span>
                <span class="text-sm text-slate-500">{{ $article->published_at->format('d M Y') }}</span>
            </div>
            
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight text-slate-900 mb-6 leading-tight">
                {{ $article->title }}
            </h1>
        </div>

        <article class="prose prose-slate prose-lg max-w-none prose-headings:font-bold prose-a:text-teal-600 bg-white p-8 rounded-3xl shadow-sm border border-slate-200">
            {!! $article->content !!}
        </article>
        
        <div class="mt-12 bg-slate-100 p-8 rounded-2xl flex items-center justify-between">
            <div>
                <h3 class="font-bold text-lg text-slate-800 mb-1">Butuh Bantuan Lebih Lanjut?</h3>
                <p class="text-slate-600">Gunakan tools kami untuk menghadapi teror pinjol ilegal.</p>
            </div>
            <a href="/#anti-terror" class="px-6 py-3 bg-rose-600 text-white font-bold rounded-xl hover:bg-rose-700 transition">
                Buka Anti-Terror Toolkit
            </a>
        </div>
    </main>

    <footer class="bg-slate-800 text-slate-300 py-12 text-center mt-24">
        <p>&copy; 2026 Benteng Warga. Lindungi diri dari Pinjol Ilegal.</p>
    </footer>
</body>
</html>
