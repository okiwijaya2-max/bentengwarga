<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Benteng Warga - Lindungi Diri dari Pinjol Ilegal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="antialiased bg-slate-50 text-slate-800">

    <!-- Hero Section (Split Screen) -->
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Preventive Path -->
        <div class="flex-1 bg-teal-600 text-white p-8 lg:p-16 flex flex-col justify-center items-start transition-all">
            <h1 class="text-4xl lg:text-6xl font-bold tracking-tight mb-4">Pencegahan</h1>
            <p class="text-lg lg:text-xl leading-relaxed mb-8 text-teal-100">
                Edukasi, cek legalitas aplikasi pinjol, dan pelajari cara menghindari jeratan hutang berbunga eksponensial.
            </p>
            <div class="space-y-4 w-full max-w-md">
                <a href="#pinjol-checker" class="block w-full text-center bg-white text-teal-700 font-bold py-3 rounded-xl hover:shadow-lg transition transform hover:-translate-y-1">Cek Legalitas Pinjol</a>
                <a href="#snowball-calculator" class="block w-full text-center border-2 border-white text-white font-bold py-3 rounded-xl hover:bg-white hover:text-teal-700 transition transform hover:-translate-y-1">Kalkulator Bunga Berbunga</a>
                <a href="{{ route('edukasi', ['kategori' => 'preventive']) }}" class="block w-full text-center text-teal-100 hover:text-white transition mt-4 font-semibold">Baca Artikel Edukasi →</a>
            </div>
        </div>

        <!-- Curative Path -->
        <div class="flex-1 bg-rose-600 text-white p-8 lg:p-16 flex flex-col justify-center items-start transition-all">
            <h1 class="text-4xl lg:text-6xl font-bold tracking-tight mb-4">Krisis & Bantuan</h1>
            <p class="text-lg lg:text-xl leading-relaxed mb-8 text-rose-100">
                Langkah perlindungan dari teror Debt Collector, skrip perlawanan hukum, dan generator surat pengaduan resmi.
            </p>
            <div class="space-y-4 w-full max-w-md">
                <a href="#anti-terror" class="block w-full text-center bg-white text-rose-700 font-bold py-3 rounded-xl hover:shadow-lg transition transform hover:-translate-y-1">Anti-Teror Toolkit</a>
                <a href="#complaint-generator" class="block w-full text-center border-2 border-white text-white font-bold py-3 rounded-xl hover:bg-white hover:text-rose-700 transition transform hover:-translate-y-1">Generator Surat Perlindungan</a>
                <a href="{{ route('edukasi', ['kategori' => 'curative']) }}" class="block w-full text-center text-rose-100 hover:text-white transition mt-4 font-semibold">Baca Solusi Krisis →</a>
            </div>
        </div>
    </div>

    <!-- Content Sections -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-24">
        
        <section id="pinjol-checker" class="scroll-mt-16">
            <div class="max-w-3xl mx-auto">
                @livewire('pinjol-checker')
            </div>
        </section>

        <section id="snowball-calculator" class="scroll-mt-16">
            <div class="max-w-4xl mx-auto">
                @livewire('snowball-calculator')
            </div>
        </section>

        <section id="anti-terror" class="scroll-mt-16">
            <div class="max-w-3xl mx-auto">
                @livewire('anti-terror-toolkit')
            </div>
        </section>

        <section id="complaint-generator" class="scroll-mt-16">
            <div class="max-w-3xl mx-auto">
                @livewire('complaint-generator')
            </div>
        </section>

    </main>

    <footer class="bg-slate-800 text-slate-300 py-12 text-center">
        <p>&copy; 2026 Benteng Warga. Lindungi diri dari Pinjol Ilegal.</p>
        <p class="text-sm mt-2">Dibuat untuk kebaikan bersama. Data generator tidak disimpan di server kami.</p>
    </footer>

    @livewireScripts
</body>
</html>
