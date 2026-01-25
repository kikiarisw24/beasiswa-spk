<x-filament-panels::page>
    @php
        $data = $this->getViewData();
        $summary = $data['summary'];
        $topPerformers = $data['topPerformers'];
        $criteriaAnalysis = $data['criteriaAnalysis'];
        $prodiAnalysis = $data['prodiAnalysis'];
    @endphp

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Total Pendaftar</h3>
            <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $summary['total_pendaftar'] }}</p>
            <div class="mt-3 space-y-1 text-xs">
                <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-400">Pending:</span>
                    <span class="font-semibold text-warning-600">{{ $summary['pending'] }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-400">Verified:</span>
                    <span class="font-semibold text-success-600">{{ $summary['verified'] }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-400">Rejected:</span>
                    <span class="font-semibold text-danger-600">{{ $summary['rejected'] }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Sudah Dihitung</h3>
            <p class="text-3xl font-bold text-purple-600 dark:text-purple-400">{{ $summary['calculated'] }}</p>
            <p class="mt-3 text-xs text-gray-600 dark:text-gray-400">
                Dari {{ $summary['verified'] }} peserta verified
            </p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Rata-rata IPK</h3>
            <p class="text-3xl font-bold text-blue-600 dark:text-blue-400">
                {{ number_format($summary['avg_ipk'] ?? 0, 2) }}</p>
            <p class="mt-3 text-xs text-gray-600 dark:text-gray-400">
                Peserta terverifikasi
            </p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Avg Final Score</h3>
            <p class="text-3xl font-bold text-success-600 dark:text-success-400">
                {{ number_format($summary['avg_final_score'] ?? 0, 2) }}</p>
            <p class="mt-3 text-xs text-gray-600 dark:text-gray-400">
                Hasil perhitungan
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- Top 10 Performers --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Top 10 Peserta</h2>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    @forelse($topPerformers as $index => $performer)
                        <div
                            class="flex items-center gap-3 p-3 rounded-lg {{ $index < 3 ? 'bg-warning-50 dark:bg-warning-900/10' : 'bg-gray-50 dark:bg-gray-700/50' }}">
                            <div class="flex-shrink-0">
                                <span
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-full {{ $index < 3 ? 'bg-warning-500 text-white' : 'bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300' }} font-bold text-sm">
                                    {{ $index + 1 }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">
                                    {{ $performer['participant']['nama_lengkap'] }}
                                </p>
                                <p class="text-xs text-gray-600 dark:text-gray-400">
                                    {{ $performer['participant']['nim'] }} • {{ $performer['participant']['prodi'] }}
                                </p>
                            </div>
                            <div class="flex-shrink-0">
                                <span
                                    class="px-2 py-1 text-xs font-bold rounded bg-success-100 text-success-800 dark:bg-success-900/20 dark:text-success-400">
                                    {{ number_format($performer['final_score'], 2) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-500 dark:text-gray-400 py-4">Belum ada data</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Criteria Analysis --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Analisis Kriteria</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex justify-between items-center p-3 bg-blue-50 dark:bg-blue-900/10 rounded-lg">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Rata-rata IPK</span>
                        <span
                            class="text-lg font-bold text-blue-600 dark:text-blue-400">{{ number_format($criteriaAnalysis['avg_ipk'] ?? 0, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-success-50 dark:bg-success-900/10 rounded-lg">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">IPK Tertinggi</span>
                        <span
                            class="text-lg font-bold text-success-600 dark:text-success-400">{{ number_format($criteriaAnalysis['max_ipk'] ?? 0, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-danger-50 dark:bg-danger-900/10 rounded-lg">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">IPK Terendah</span>
                        <span
                            class="text-lg font-bold text-danger-600 dark:text-danger-400">{{ number_format($criteriaAnalysis['min_ipk'] ?? 0, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-warning-50 dark:bg-warning-900/10 rounded-lg">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Avg Penghasilan Ortu</span>
                        <span class="text-lg font-bold text-warning-600 dark:text-warning-400">Rp
                            {{ number_format($criteriaAnalysis['avg_penghasilan'] ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-purple-50 dark:bg-purple-900/10 rounded-lg">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Avg Tanggungan</span>
                        <span
                            class="text-lg font-bold text-purple-600 dark:text-purple-400">{{ number_format($criteriaAnalysis['avg_tanggungan'] ?? 0, 1) }}
                            orang</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Prodi Distribution --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Distribusi Program Studi</h2>
        </div>
        <div class="p-6">
            <div class="space-y-3">
                @foreach ($prodiAnalysis as $item)
                    @php
                        $maxTotal = max(array_column($prodiAnalysis, 'total'));
                        $percentage = $maxTotal > 0 ? ($item['total'] / $maxTotal) * 100 : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span
                                class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $item['prodi'] }}</span>
                            <span class="text-sm font-bold text-primary-600 dark:text-primary-400">{{ $item['total'] }}
                                peserta</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                            <div class="bg-primary-600 dark:bg-primary-500 h-3 rounded-full transition-all"
                                style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Info --}}
    <div class="mt-6 bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500 p-4 rounded-lg">
        <div class="flex items-start gap-3">
            <x-filament::icon icon="heroicon-o-information-circle"
                class="w-5 h-5 text-primary-500 mt-0.5 flex-shrink-0" />
            <div class="text-sm text-primary-800 dark:text-primary-200">
                <p class="font-semibold mb-1">Informasi Laporan</p>
                <p>Laporan ini menampilkan ringkasan data seleksi beasiswa. Gunakan tombol Export di atas untuk
                    mengunduh laporan lengkap dalam format PDF atau Excel.</p>
            </div>
        </div>
    </div>
</x-filament-panels::page>
