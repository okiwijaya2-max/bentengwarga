<div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200" x-data="snowballCalculator()">
    <h2 class="text-2xl font-bold text-slate-800 mb-4">Kalkulator Bunga Berbunga</h2>
    <p class="text-slate-600 mb-6">Simulasikan bagaimana utang pinjol ilegal membengkak karena bunga harian dan denda yang tidak wajar.</p>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Pinjaman Awal (Rp)</label>
                <input type="number" x-model.number="principal" class="w-full h-12 rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Bunga Harian (%)</label>
                <input type="number" step="0.1" x-model.number="dailyRate" class="w-full h-12 rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
                <p class="text-xs text-slate-500 mt-1">Pinjol ilegal sering mematok 1% - 3% per hari.</p>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Denda Harian (%)</label>
                <input type="number" step="0.1" x-model.number="dailyPenalty" class="w-full h-12 rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Lama Menunggak (Hari)</label>
                <input type="range" x-model.number="days" min="1" max="90" class="w-full mt-2 accent-teal-600">
                <div class="text-center font-bold text-teal-700 mt-1" x-text="days + ' Hari'"></div>
            </div>
        </div>
        
        <div class="bg-rose-50 rounded-xl p-6 border border-rose-200 flex flex-col justify-center">
            <h3 class="text-lg font-bold text-rose-800 mb-2">Total Utang Anda Menjadi:</h3>
            <div class="text-4xl font-extrabold text-rose-600 mb-4" x-text="formatCurrency(calculateTotal())"></div>
            
            <div class="space-y-2 text-sm text-rose-900 border-t border-rose-200 pt-4">
                <div class="flex justify-between">
                    <span>Pinjaman Pokok:</span>
                    <span class="font-bold" x-text="formatCurrency(principal)"></span>
                </div>
                <div class="flex justify-between">
                    <span>Total Bunga:</span>
                    <span class="font-bold" x-text="formatCurrency(calculateInterest())"></span>
                </div>
                <div class="flex justify-between">
                    <span>Total Denda:</span>
                    <span class="font-bold" x-text="formatCurrency(calculatePenalty())"></span>
                </div>
            </div>
            <p class="text-xs text-rose-600 mt-4 italic">
                *OJK melarang total bunga & denda melebihi 100% dari pokok pinjaman. Pinjol ilegal mengabaikan aturan ini.
            </p>
        </div>
    </div>
</div>

<script>
    function snowballCalculator() {
        return {
            principal: 1000000,
            dailyRate: 1,
            dailyPenalty: 1,
            days: 30,
            
            calculateInterest() {
                // Pinjol ilegal often uses simple interest per day but adds up infinitely
                // total interest = principal * (rate/100) * days
                return (this.principal * (this.dailyRate / 100)) * this.days;
            },
            
            calculatePenalty() {
                return (this.principal * (this.dailyPenalty / 100)) * this.days;
            },
            
            calculateTotal() {
                return this.principal + this.calculateInterest() + this.calculatePenalty();
            },
            
            formatCurrency(value) {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value);
            }
        }
    }
</script>
