<div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Generator Surat Pengaduan</h2>
        <span class="inline-flex items-center px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold">
            🔒 Data Anda diproses aman di perangkat & tidak disimpan di server
        </span>
    </div>

    @if(!$isGenerated)
        <!-- Progress Bar -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div class="w-1/3 text-center">
                    <div class="w-8 h-8 mx-auto rounded-full flex items-center justify-center font-bold {{ $step >= 1 ? 'bg-teal-600 text-white' : 'bg-slate-200 text-slate-500' }}">1</div>
                    <div class="text-xs mt-2 font-semibold text-slate-600">Data Diri</div>
                </div>
                <div class="w-1/3 text-center">
                    <div class="w-8 h-8 mx-auto rounded-full flex items-center justify-center font-bold {{ $step >= 2 ? 'bg-teal-600 text-white' : 'bg-slate-200 text-slate-500' }}">2</div>
                    <div class="text-xs mt-2 font-semibold text-slate-600">Info Pinjol</div>
                </div>
                <div class="w-1/3 text-center">
                    <div class="w-8 h-8 mx-auto rounded-full flex items-center justify-center font-bold {{ $step >= 3 ? 'bg-teal-600 text-white' : 'bg-slate-200 text-slate-500' }}">3</div>
                    <div class="text-xs mt-2 font-semibold text-slate-600">Kronologi</div>
                </div>
            </div>
            <div class="mt-2 h-2 bg-slate-200 rounded-full overflow-hidden">
                <div class="h-full bg-teal-600 transition-all duration-300" style="width: {{ ($step / 3) * 100 }}%"></div>
            </div>
        </div>

        <form wire:submit.prevent="{{ $step === 3 ? 'generate' : 'nextStep' }}">
            <!-- Step 1: Data Diri -->
            @if($step === 1)
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap Sesuai KTP</label>
                        <input type="text" wire:model="name" class="w-full h-12 rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                        @error('name') <span class="text-rose-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor Induk Kependudukan (NIK)</label>
                        <input type="text" wire:model="nik" class="w-full h-12 rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                        @error('nik') <span class="text-rose-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor Telepon/WhatsApp</label>
                        <input type="text" wire:model="phone" class="w-full h-12 rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                        @error('phone') <span class="text-rose-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            @endif

            <!-- Step 2: Info Pinjol -->
            @if($step === 2)
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Aplikasi Pinjol</label>
                        <input type="text" wire:model="pinjol_name" class="w-full h-12 rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                        @error('pinjol_name') <span class="text-rose-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Platform Pencairan</label>
                        <select wire:model="platform" class="w-full h-12 rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                            <option value="">Pilih Platform...</option>
                            <option value="Aplikasi Android/iOS">Aplikasi Android/iOS</option>
                            <option value="Website">Website</option>
                            <option value="WhatsApp/Telegram">WhatsApp/Telegram (Jalur Pribadi)</option>
                        </select>
                        @error('platform') <span class="text-rose-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            @endif

            <!-- Step 3: Kronologi -->
            @if($step === 3)
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Jelaskan Kronologi Kejadian Singkat</label>
                        <textarea wire:model="chronology" rows="5" class="w-full rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm" placeholder="Contoh: Saya meminjam Rp 1.000.000, namun yang cair hanya Rp 600.000. Saat ini saya diteror..."></textarea>
                        @error('chronology') <span class="text-rose-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            @endif

            <div class="mt-8 flex justify-between">
                @if($step > 1)
                    <button type="button" wire:click="previousStep" class="px-6 py-3 bg-slate-200 text-slate-700 font-bold rounded-xl hover:bg-slate-300 transition">Kembali</button>
                @else
                    <div></div>
                @endif

                @if($step < 3)
                    <button type="submit" class="px-6 py-3 bg-teal-600 text-white font-bold rounded-xl hover:bg-teal-700 transition">Selanjutnya</button>
                @else
                    <button type="submit" class="px-6 py-3 bg-rose-600 text-white font-bold rounded-xl hover:bg-rose-700 transition flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Generate Surat Perlindungan
                    </button>
                @endif
            </div>
        </form>
    @else
        <!-- Result -->
        <div class="border border-slate-200 rounded-xl p-6 bg-slate-50" id="print-area">
            <h3 class="text-center font-bold text-xl uppercase mb-6">Surat Pengaduan & Perlindungan Hukum</h3>
            <p class="mb-2"><strong>Perihal:</strong> Pengaduan Tindakan Intimidasi dan Penagihan Tidak Wajar</p>
            <p class="mb-4"><strong>Kepada Yth.</strong><br>Otoritas Jasa Keuangan (OJK) / Kepolisian Republik Indonesia</p>
            
            <p class="mb-4">Dengan hormat, saya yang bertanda tangan di bawah ini:</p>
            <table class="mb-4 w-full">
                <tr><td class="w-1/3 py-1">Nama Lengkap</td><td class="font-bold">: {{ $name }}</td></tr>
                <tr><td class="py-1">NIK</td><td class="font-bold">: {{ $nik }}</td></tr>
                <tr><td class="py-1">No. Telepon</td><td class="font-bold">: {{ $phone }}</td></tr>
            </table>

            <p class="mb-4">Melaporkan tindakan ancaman, intimidasi, dan pelanggaran hukum dari entitas Pinjaman Online:</p>
            <table class="mb-4 w-full">
                <tr><td class="w-1/3 py-1">Nama Aplikasi/Entitas</td><td class="font-bold">: {{ $pinjol_name }}</td></tr>
                <tr><td class="py-1">Platform</td><td class="font-bold">: {{ $platform }}</td></tr>
            </table>

            <p class="mb-2 font-bold">Kronologi Kejadian:</p>
            <p class="mb-6 p-4 bg-white border border-slate-200 rounded-lg whitespace-pre-line">{{ $chronology }}</p>

            <p class="mb-8">Tindakan dari pihak {{ $pinjol_name }} telah melanggar Undang-Undang Perlindungan Data Pribadi dan Undang-Undang ITE. Oleh karena itu, saya menuntut agar proses penagihan yang melanggar hukum segera dihentikan dan ditindaklanjuti secara hukum.</p>

            <div class="flex justify-end">
                <div class="text-center">
                    <p class="mb-16">Hormat saya,</p>
                    <p class="font-bold border-t border-slate-800 pt-2">{{ $name }}</p>
                </div>
            </div>
        </div>

        <div class="mt-8 flex gap-4">
            <button onclick="window.print()" class="flex-1 px-6 py-3 bg-slate-800 text-white font-bold rounded-xl hover:bg-slate-700 transition flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak / Simpan PDF
            </button>
            <button wire:click="resetForm" class="px-6 py-3 border-2 border-slate-300 text-slate-700 font-bold rounded-xl hover:bg-slate-100 transition">
                Buat Baru
            </button>
        </div>
        
        <style>
            @media print {
                body * { visibility: hidden; }
                #print-area, #print-area * { visibility: visible; }
                #print-area { position: absolute; left: 0; top: 0; width: 100%; }
            }
        </style>
    @endif
</div>
