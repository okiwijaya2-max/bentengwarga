<div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
    <h2 class="text-2xl font-bold text-slate-800 mb-4">Anti-Terror Toolkit</h2>
    <p class="text-slate-600 mb-6">Pilih skenario ancaman yang Anda alami untuk mendapatkan skrip perlawanan berbasis hukum.</p>
    
    <div class="mb-6 relative">
        <input 
            wire:model.live.debounce.300ms="search" 
            type="text" 
            class="w-full h-12 pl-4 pr-10 rounded-xl border-slate-300 focus:border-rose-500 focus:ring-rose-500 text-base shadow-sm" 
            placeholder="Cari kata kunci (contoh: grup wa, foto, sebar data)..."
        >
    </div>

    <div class="space-y-4" x-data="{ active: null }">
        @forelse($scenarios as $scenario)
            <div class="border border-slate-200 rounded-xl overflow-hidden transition-all duration-200" :class="active === {{ $scenario->id }} ? 'ring-2 ring-rose-500 shadow-md' : ''">
                <button 
                    @click="active = active === {{ $scenario->id }} ? null : {{ $scenario->id }}" 
                    class="w-full text-left p-4 bg-slate-50 hover:bg-slate-100 flex justify-between items-center focus:outline-none"
                >
                    <span class="font-bold text-slate-800 text-lg">{{ $scenario->title }}</span>
                    <svg class="w-6 h-6 text-slate-400 transform transition-transform" :class="active === {{ $scenario->id }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                
                <div x-show="active === {{ $scenario->id }}" x-collapse class="p-4 bg-white border-t border-slate-200">
                    <p class="text-slate-700 mb-4">{{ $scenario->description }}</p>
                    
                    @if($scenario->quick_action_script)
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Skrip Balasan (Copy-Paste):</label>
                        <div class="relative bg-slate-100 border-l-4 border-rose-500 p-4 rounded-r-lg">
                            <p class="font-mono text-sm text-slate-800 break-words pr-8" id="script-{{ $scenario->id }}">
                                {{ $scenario->quick_action_script }}
                            </p>
                            <button 
                                @click="navigator.clipboard.writeText(document.getElementById('script-{{ $scenario->id }}').innerText); $dispatch('notify', 'Teks berhasil disalin!')" 
                                class="absolute top-2 right-2 text-slate-500 hover:text-rose-600 p-2 bg-white rounded-md shadow-sm border border-slate-200"
                                title="Copy to Clipboard"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            </button>
                        </div>
                    </div>
                    @endif

                    @if($scenario->legalDocument)
                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-bold text-slate-700">Dasar Hukum:</p>
                            <p class="text-sm text-slate-600">{{ $scenario->legalDocument->title }}</p>
                        </div>
                        <a href="{{ $scenario->legalDocument->file_path }}" target="_blank" class="px-4 py-2 bg-slate-800 text-white text-sm font-bold rounded-lg hover:bg-slate-700 transition">Lihat Dokumen</a>
                    </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-center">
                <p class="text-slate-600">Skenario tidak ditemukan.</p>
            </div>
        @endforelse
    </div>
    
    <!-- Toast Notification (Alpine) -->
    <div x-data="{ show: false, message: '' }" 
         @notify.window="message = $event.detail; show = true; setTimeout(() => show = false, 3000)"
         class="fixed bottom-4 right-4 z-50">
        <div x-show="show" x-transition class="bg-slate-800 text-white px-6 py-3 rounded-xl shadow-lg flex items-center">
            <svg class="w-5 h-5 mr-2 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span x-text="message"></span>
        </div>
    </div>
</div>
