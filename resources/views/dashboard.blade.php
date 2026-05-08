@extends('layouts.app')

@section('content')
    <div class="max-w-[95%] mx-auto">
        <!-- Header & Stats -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
            <div>
                <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight mb-2">ELIGIBLE</h1>
                <p class="text-slate-500 font-medium">Sistem penentuan siswa terbaik dengan akurasi tinggi.</p>
            </div>
            
            <div class="flex gap-4">
                <div class="glass-card px-6 py-4 rounded-3xl flex items-center gap-4">
                    <div class="w-12 h-12 bg-brand-50 rounded-2xl flex items-center justify-center text-brand-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Siswa</p>
                        <p class="text-2xl font-black text-slate-800">{{ $studentsCount }}</p>
                    </div>
                </div>
                <div class="glass-card px-6 py-4 rounded-3xl flex items-center gap-4">
                    <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Eligible</p>
                        <p class="text-2xl font-black text-emerald-600">{{ $eligibleCount }}<span class="text-sm font-medium text-slate-300 ml-1">/ {{ $quota }}</span></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left: Controls -->
            <div class="lg:col-span-4 space-y-8">
                <!-- Upload Box -->
                <div class="glass-card p-8 rounded-[2rem] relative overflow-hidden group">
                    <div class="flex items-center justify-between mb-6 relative z-10">
                        <h3 class="text-xl font-bold text-slate-800">Upload Data</h3>
                        <a href="{{ route('template.download') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-600 bg-brand-50 px-4 py-2 rounded-xl hover:bg-brand-600 hover:text-white transition-all duration-300 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Unduh Template
                        </a>
                    </div>

                    <form action="{{ route('import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="relative" id="drop-zone">
                            <input type="file" name="file" id="file" class="hidden" accept=".csv" required onchange="handleFileSelect(this.files)" />
                            <label for="file" id="file-label" class="flex flex-col items-center justify-center w-full py-10 border-2 border-dashed border-slate-200 rounded-3xl cursor-pointer hover:bg-slate-50 transition-all hover:border-brand-300 group/label">
                                <div class="w-14 h-14 bg-brand-50 rounded-2xl flex items-center justify-center text-brand-500 mb-4 group-hover/label:scale-110 transition-transform" id="upload-icon">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                </div>
                                <span class="text-sm font-bold text-slate-500 text-center px-4" id="file-name-display">Pilih File CSV atau <br/><span class="text-indigo-500">Drag & Drop</span> ke sini</span>
                            </label>
                        </div>
                        <button type="submit" class="w-full btn-premium btn-primary text-sm">
                            Mulai Proses Seleksi
                        </button>
                    </form>
                </div>

                <!-- Weights Box -->
                <div class="glass-card p-8 rounded-[2rem]">
                    <h3 class="text-xl font-bold text-slate-800 mb-6">Bobot Semester</h3>
                    <form action="{{ route('weights.update') }}" method="POST">
                        @csrf
                        <div class="space-y-5 mb-8">
                            @foreach($criterias as $criteria)
                            <div>
                                <div class="flex justify-between items-center mb-3">
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ $criteria->name }}</span>
                                    <div class="flex items-center gap-1">
                                        <input type="number" 
                                               min="0" 
                                               max="100" 
                                               value="{{ $criteria->weight * 100 }}" 
                                               class="w-16 px-2 py-1 bg-indigo-50 border border-indigo-100 rounded-lg text-xs font-black text-indigo-600 text-center focus:outline-none focus:ring-2 focus:ring-indigo-500 weight-input"
                                               data-id="{{ $criteria->id }}">
                                        <span class="text-xs font-bold text-indigo-400">%</span>
                                    </div>
                                </div>
                                <input type="range" 
                                       name="weights[{{ $criteria->id }}]" 
                                       min="0" 
                                       max="100" 
                                       value="{{ $criteria->weight * 100 }}" 
                                       class="w-full h-1.5 bg-slate-100 rounded-full appearance-none cursor-pointer accent-indigo-600 weight-slider"
                                       data-id="{{ $criteria->id }}">
                            </div>
                            @endforeach
                        </div>
                        <div class="p-4 bg-slate-50 rounded-2xl flex justify-between items-center mb-6 border border-slate-100">
                            <span class="text-sm font-bold text-slate-500">Total Bobot:</span>
                            <span id="total-weight-display" class="text-lg font-black text-indigo-600">100%</span>
                        </div>
                        <button type="submit" class="w-full py-3 rounded-2xl border-2 border-slate-100 hover:border-brand-200 hover:bg-brand-50 text-slate-700 font-bold text-sm transition-all shadow-sm">
                            Perbarui & Hitung Ulang
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right: Results Table -->
            <div class="lg:col-span-8" id="ranking-table">
                <div class="glass-card rounded-[2.5rem] overflow-hidden">
                    <div class="p-8 flex flex-col md:flex-row md:justify-between md:items-end border-b border-slate-100/60 gap-4">
                        <div>
                            <h3 class="text-2xl font-black text-slate-800 tracking-tight mb-4">Laporan Sistem</h3>
                            <div class="flex gap-2">
                                <button onclick="switchTab('ranking')" id="tab-btn-ranking" class="px-5 py-2 rounded-xl text-sm font-bold bg-indigo-50 text-indigo-700 transition-colors">Hasil Ranking</button>
                                <button onclick="switchTab('evaluasi')" id="tab-btn-evaluasi" class="px-5 py-2 rounded-xl text-sm font-bold bg-transparent text-slate-500 hover:bg-slate-50 transition-colors">Evaluasi Akurasi</button>
                            </div>
                        </div>
                        <div class="flex gap-2 mb-2">
                             <form action="{{ route('delete.all') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus SELURUH data siswa? Tindakan ini tidak bisa dibatalkan.')">
                                @csrf
                                <button type="submit" class="p-2.5 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-all duration-300" title="Bersihkan Semua Data">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                </button>
                             </form>
                             <div class="w-px h-10 bg-slate-100 mx-1"></div>
                             <a href="{{ route('export.excel') }}" class="p-2.5 rounded-xl bg-slate-50 text-slate-600 hover:bg-slate-100 transition-colors" title="Export CSV">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                            </a>
                            <a href="{{ route('export.pdf') }}" class="p-2.5 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 transition-colors" title="Export PDF">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                            </a>
                        </div>
                    </div>

                    <div id="tab-content-ranking">

                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-50/50">
                                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] cursor-help" title="Urutan posisi siswa berdasarkan Hybrid Score">Rank</th>
                                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Identitas Siswa</th>
                                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] cursor-help" title="Skor murni dari perhitungan rata-rata rapor (bobot 70%)">Skor SAW (70%)</th>
                                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] cursor-help" title="Nilai probabilitas/keyakinan dari AI (bobot 30%)">Skor ML (30%)</th>
                                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] cursor-help" title="Total gabungan SAW + ML untuk penentuan ranking final">Hybrid Score</th>
                                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] cursor-help" title="Penilaian kecerdasan buatan terhadap kelayakan siswa">AI Predict</th>
                                    <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] cursor-help" title="Keputusan akhir berdasarkan kuota 40% sekolah">Status</th>
                                    <th class="px-8 py-5 text-right text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Opsi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100/60">
                                @forelse($results as $result)
                                <tr class="group hover:bg-slate-50/40 transition-colors {{ !$result->student->is_active ? 'opacity-40 grayscale' : '' }}">
                                    <td class="px-8 py-6">
                                        <div class="w-10 h-10 flex items-center justify-center rounded-2xl {{ $result->rank <= 3 && $result->student->is_active ? 'bg-amber-100 text-amber-700 font-black' : 'bg-slate-100 text-slate-600 font-bold' }} shadow-sm">
                                            {{ $result->rank > 0 ? $result->rank : '-' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-6">
                                        <div class="font-bold text-slate-800">{{ $result->student->nama }}</div>
                                        <div class="text-xs font-medium text-slate-400">{{ $result->student->nis }}</div>
                                    </td>
                                    <td class="px-6 py-6">
                                        <div class="inline-flex px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-bold font-mono text-[11px]">
                                            {{ number_format($result->v_score, 4) }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-6">
                                        <div class="inline-flex px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-600 font-bold font-mono text-[11px]">
                                            {{ number_format($result->proba_ml, 4) }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-6">
                                        <div class="inline-flex px-3 py-1 rounded-lg bg-brand-50 text-brand-700 font-black font-mono text-sm shadow-sm border border-brand-100">
                                            {{ number_format($result->skor_hybrid, 4) }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-6">
                                        <span class="inline-flex items-center gap-1 text-[10px] font-black {{ $result->label_ml ? 'text-indigo-600' : 'text-slate-400' }}">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                            {{ $result->label_ml ? 'REKOMEN' : 'TIDAK' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-6">
                                        @if(!$result->student->is_active)
                                            <span class="text-xs font-bold text-slate-400">Dibatalkan</span>
                                        @elseif($result->is_eligible)
                                            <span class="inline-flex items-center gap-1.5 text-xs font-black text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-100">
                                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                                                ELIGIBLE
                                            </span>
                                        @else
                                            <span class="text-xs font-bold text-rose-400">TIDAK LOLOS</span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-6 text-right">
                                        <form action="{{ route('student.toggle', $result->student->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="p-2 rounded-xl border border-slate-100 text-slate-400 hover:text-rose-500 hover:border-rose-100 hover:bg-rose-50 transition-all" onclick="return confirm('Update status siswa?')">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-8 py-20 text-center">
                                        <p class="text-slate-400 font-medium">Belum ada data yang diproses.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($results->hasPages())
                        <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100/60 shadow-inner">
                            {{ $results->links() }}
                        </div>
                    @endif
                    </div>

                    <div id="tab-content-evaluasi" class="hidden">
                        @if($evaluation)
                            <div class="p-8 space-y-8">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <div class="p-6 rounded-[2rem] border-2 border-slate-100 {{ $evaluation['spearman'] >= 0.7 ? 'bg-emerald-50 border-emerald-100' : 'bg-rose-50 border-rose-100' }} shadow-sm">
                                        <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Korelasi Spearman ($r_s$)</p>
                                        <p class="text-4xl font-black tracking-tighter mb-2 {{ $evaluation['spearman'] >= 0.7 ? 'text-emerald-700' : 'text-rose-700' }}">{{ $evaluation['spearman'] }}</p>
                                        <p class="text-sm font-bold {{ $evaluation['spearman'] >= 0.7 ? 'text-emerald-600' : 'text-rose-600' }}">
                                            @if($evaluation['spearman'] >= 0.7)
                                                <span class="inline-flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Sistem Sangat Akurat (Valid)</span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg> Bobot Perlu Dievaluasi</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="p-6 rounded-[2rem] border-2 border-slate-100 bg-white shadow-sm">
                                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Akurasi Top-1</p>
                                        <p class="text-4xl font-black text-slate-800 tracking-tighter mb-2">{{ $evaluation['top1_accuracy'] }}%</p>
                                        <p class="text-sm font-medium text-slate-500">Kesesuaian Peringkat 1</p>
                                    </div>
                                    <div class="p-6 rounded-[2rem] border-2 border-slate-100 bg-white shadow-sm">
                                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Akurasi Top-40%</p>
                                        <p class="text-4xl font-black text-slate-800 tracking-tighter mb-2">{{ $evaluation['top40_accuracy'] }}%</p>
                                        <p class="text-sm font-medium text-slate-500">Kesesuaian Daftar Eligible</p>
                                    </div>
                                </div>
                                
                                <div class="border-2 border-slate-100 rounded-3xl overflow-hidden bg-white shadow-sm">
                                    <table class="w-full text-left">
                                        <thead class="bg-slate-50/80 border-b border-slate-100">
                                            <tr>
                                                <th class="px-6 py-4 text-xs font-black text-slate-500 uppercase tracking-wider">Nama Siswa</th>
                                                <th class="px-6 py-4 text-xs font-black text-slate-500 uppercase tracking-wider text-center">Rank SPK</th>
                                                <th class="px-6 py-4 text-xs font-black text-slate-500 uppercase tracking-wider text-center">Rank Pakar</th>
                                                <th class="px-6 py-4 text-xs font-black text-slate-500 uppercase tracking-wider text-center">Selisih ($d$)</th>
                                                <th class="px-6 py-4 text-xs font-black text-slate-500 uppercase tracking-wider text-center">$d^2$</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-50">
                                            @foreach($evaluation['eval_results'] as $eval)
                                                <tr class="hover:bg-slate-50/50 transition-colors">
                                                    <td class="px-6 py-4 font-bold text-slate-700">{{ $eval['nama'] }}</td>
                                                    <td class="px-6 py-4 text-center">
                                                        <span class="inline-flex w-8 h-8 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 font-bold">{{ $eval['rank_spk'] }}</span>
                                                    </td>
                                                    <td class="px-6 py-4 text-center">
                                                        <span class="inline-flex w-8 h-8 items-center justify-center rounded-xl bg-slate-100 text-slate-600 font-bold">{{ $eval['rank_pakar'] }}</span>
                                                    </td>
                                                    <td class="px-6 py-4 text-center font-mono text-slate-400 font-bold">{{ $eval['d'] }}</td>
                                                    <td class="px-6 py-4 text-center font-mono text-slate-400 font-bold">{{ $eval['d2'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot class="bg-slate-50/80 border-t border-slate-100 font-bold text-slate-700">
                                            <tr>
                                                <td colspan="4" class="px-6 py-4 text-right uppercase text-xs tracking-wider text-slate-500">Total $\sum d^2$:</td>
                                                <td class="px-6 py-4 text-center text-lg text-indigo-600">{{ $evaluation['d2_sum'] }}</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        @else
                            <div class="p-20 text-center">
                                <div class="w-20 h-20 bg-slate-50 rounded-[2rem] flex items-center justify-center mx-auto mb-6 text-slate-400">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <h4 class="text-xl font-black text-slate-800 mb-2 tracking-tight">Evaluasi Belum Tersedia</h4>
                                <p class="text-slate-500 font-medium max-w-md mx-auto">Sistem memerlukan acuan <b>Urutan Pakar</b> untuk menghitung akurasi. Silakan unggah data CSV dengan menyertakan kolom "Urutan".</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script for weight validation & dynamic UI -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sliders = document.querySelectorAll('.weight-slider');
            const inputs = document.querySelectorAll('.weight-input');
            const totalDisplay = document.getElementById('total-weight-display');
            
            function updateTotal() {
                let total = 0;
                inputs.forEach(input => {
                    const value = parseInt(input.value) || 0;
                    total += value;
                });
                
                totalDisplay.textContent = total + '%';
                
                if (total === 100) {
                    totalDisplay.classList.remove('text-rose-600');
                    totalDisplay.classList.add('text-indigo-600');
                } else {
                    totalDisplay.classList.remove('text-indigo-600');
                    totalDisplay.classList.add('text-rose-600');
                }
            }

            // Sync Slider to Input
            sliders.forEach(slider => {
                slider.addEventListener('input', function() {
                    const id = this.getAttribute('data-id');
                    const input = document.querySelector(`.weight-input[data-id="${id}"]`);
                    input.value = this.value;
                    updateTotal();
                });
            });

            // Sync Input to Slider
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    const id = this.getAttribute('data-id');
                    const slider = document.querySelector(`.weight-slider[data-id="${id}"]`);
                    let val = parseInt(this.value);
                    if (val > 100) { val = 100; this.value = 100; }
                    if (val < 0 || isNaN(val)) { val = 0; }
                    slider.value = val;
                    updateTotal();
                });
            });
            
            updateTotal();
        });

        // Drag and Drop Logic
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('file');
        const fileDisplay = document.getElementById('file-name-display');
        const fileLabel = document.getElementById('file-label');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => {
                fileLabel.classList.add('bg-indigo-50', 'border-indigo-300');
                fileLabel.classList.remove('border-slate-200');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, () => {
                fileLabel.classList.remove('bg-indigo-50', 'border-indigo-300');
                fileLabel.classList.add('border-slate-200');
            }, false);
        });

        dropZone.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files.length) {
                fileInput.files = files;
                handleFileSelect(files);
            }
        }

        function handleFileSelect(files) {
            if (files.length) {
                fileDisplay.innerHTML = `<span class="text-indigo-600 font-black">${files[0].name}</span>`;
                fileLabel.classList.add('border-indigo-400', 'bg-indigo-50/30');
            }
        }

        function switchTab(tab) {
            const btnRanking = document.getElementById('tab-btn-ranking');
            const btnEvaluasi = document.getElementById('tab-btn-evaluasi');
            const contentRanking = document.getElementById('tab-content-ranking');
            const contentEvaluasi = document.getElementById('tab-content-evaluasi');

            if (tab === 'ranking') {
                btnRanking.className = 'px-5 py-2 rounded-xl text-sm font-bold bg-indigo-50 text-indigo-700 transition-colors';
                btnEvaluasi.className = 'px-5 py-2 rounded-xl text-sm font-bold bg-transparent text-slate-500 hover:bg-slate-50 transition-colors';
                contentRanking.classList.remove('hidden');
                contentEvaluasi.classList.add('hidden');
            } else {
                btnEvaluasi.className = 'px-5 py-2 rounded-xl text-sm font-bold bg-indigo-50 text-indigo-700 transition-colors';
                btnRanking.className = 'px-5 py-2 rounded-xl text-sm font-bold bg-transparent text-slate-500 hover:bg-slate-50 transition-colors';
                contentEvaluasi.classList.remove('hidden');
                contentRanking.classList.add('hidden');
            }
        }
    </script>
@endsection
