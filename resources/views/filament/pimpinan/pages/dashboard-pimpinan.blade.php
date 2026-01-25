@php
    use App\Models\Participant;
    use App\Models\ProfileMatchingResult;
@endphp

<x-filament-panels::page>
    @php
        $data = $this->getViewData();
        $stats = $data['stats'];
        $topRanking = $data['topRanking'];
        $statusDistribution = $data['statusDistribution'];
        $prodiDistribution = $data['prodiDistribution'];
    @endphp

    {{-- Welcome Header --}}
    <div class="mb-6 bg-gradient-to-r from-primary-600 to-primary-800 rounded-lg shadow-lg p-6 text-white">
        <h2 class="text-2xl font-bold mb-2">Selamat Datang, {{ auth()->user()->name }}</h2>
        <p class="text-primary-100">Dashboard monitoring seleksi beasiswa</p>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Pendaftar</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['total_peserta'] }}</p>
                </div>
                <div class="bg-primary-100 dark:bg-primary-900/20 p-3 rounded-lg">
                    <x-filament::icon icon="heroicon-o-users" class="w-6 h-6 text-primary-600 dark:text-primary-400" />
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Terverifikasi</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['verified'] }}</p>
                    <p class="text-xs text-success-600 dark:text-success-400 mt-1">
                        {{ number_format($stats['verification_rate'], 1) }}%</p>
                </div>
                <div class="bg-success-100 dark:bg-success-900/20 p-3 rounded-lg">
                    <x-filament::icon icon="heroicon-o-check-circle"
                        class="w-6 h-6 text-success-600 dark:text-success-400" />
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Sudah Dihitung</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['calculated'] }}</p>
                </div>
                <div class="bg-purple-100 dark:bg-purple-900/20 p-3 rounded-lg">
                    <x-filament::icon icon="heroicon-o-calculator"
                        class="w-6 h-6 text-purple-600 dark:text-purple-400" />
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Rata-rata Skor</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">
                        {{ number_format($stats['avg_final_score'] ?? 0, 2) }}</p>
                </div>
                <div class="bg-warning-100 dark:bg-warning-900/20 p-3 rounded-lg">
                    <x-filament::icon icon="heroicon-o-chart-bar"
                        class="w-6 h-6 text-warning-600 dark:text-warning-400" />
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Aksi Cepat</h2>
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
            {{-- <a href="{{ route('filament.pimpinan.pages.ranking-beasiswa') }}"
                class="flex flex-col items-center p-4 rounded-lg border-2 border-gray-200 dark:border-gray-700 hover:border-warning-500 hover:bg-warning-50 dark:hover:bg-warning-900/10 transition-all group">
                <div class="bg-warning-500 p-3 rounded-lg mb-3 group-hover:scale-110 transition-transform">
                    <x-filament::icon icon="heroicon-o-trophy" class="w-6 h-6 text-white" />
                </div>
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Lihat Ranking</span>
            </a> --}}

            <a href="{{ route('filament.pimpinan.pages.laporan-beasiswa') }}"
                class="flex flex-col items-center p-4 rounded-lg border-2 border-gray-200 dark:border-gray-700 hover:border-primary-500 hover:bg-primary-50 dark:hover:bg-primary-900/10 transition-all group">
                <div class="bg-primary-500 p-3 rounded-lg mb-3 group-hover:scale-110 transition-transform">
                    <x-filament::icon icon="heroicon-o-document-text" class="w-6 h-6 text-white" />
                </div>
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Laporan</span>
            </a>

            <a href="{{ route('filament.pimpinan.pages.monitoring') }}"
                class="flex flex-col items-center p-4 rounded-lg border-2 border-gray-200 dark:border-gray-700 hover:border-success-500 hover:bg-success-50 dark:hover:bg-success-900/10 transition-all group">
                <div class="bg-success-500 p-3 rounded-lg mb-3 group-hover:scale-110 transition-transform">
                    <x-filament::icon icon="heroicon-o-chart-pie" class="w-6 h-6 text-white" />
                </div>
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Monitoring</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Top 5 Ranking --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Top 5 Ranking</h2>
                    <a href="{{ route('filament.pimpinan.pages.ranking-beasiswa') }}"
                        class="text-sm font-medium text-primary-600 hover:text-primary-700 dark:text-primary-400">
                        Lihat Semua →
                    </a>
                </div>
            </div>
            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($topRanking as $item)
                    <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                        <div class="flex items-center gap-3">
                            @if ($item['rank'] <= 3)
                                <x-filament::icon icon="heroicon-s-trophy"
                                    class="w-6 h-6 {{ $item['rank'] === 1 ? 'text-yellow-500' : ($item['rank'] === 2 ? 'text-gray-400' : 'text-orange-600') }}" />
                            @else
                                <div class="w-6 h-6 flex items-center justify-center text-gray-500 font-bold">
                                    {{ $item['rank'] }}
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-gray-900 dark:text-white truncate">{{ $item['nama'] }}</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $item['nim'] }} •
                                    {{ $item['prodi'] }}</p>
                            </div>
                            <div class="text-right">
                                <span
                                    class="px-2 py-1 text-sm font-bold rounded-full bg-success-100 text-success-800 dark:bg-success-900/20 dark:text-success-400">
                                    {{ number_format($item['final_score'], 2) }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                        <p>Belum ada ranking</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Distribusi Status --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Distribusi Status Peserta</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach ($statusDistribution as $item)
                        @php
                            $total = $stats['total_peserta'] > 0 ? $stats['total_peserta'] : 1;
                            $percentage = ($item['count'] / $total) * 100;
                            $colors = [
                                'Pending' => ['bg' => 'bg-warning-600', 'text' => 'text-warning-600'],
                                'Verified' => ['bg' => 'bg-success-600', 'text' => 'text-success-600'],
                                'Rejected' => ['bg' => 'bg-danger-600', 'text' => 'text-danger-600'],
                            ];
                            $color = $colors[$item['status']] ?? ['bg' => 'bg-gray-600', 'text' => 'text-gray-600'];
                        @endphp
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span
                                    class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $item['status'] }}</span>
                                <span class="text-sm font-semibold {{ $color['text'] }}">
                                    {{ $item['count'] }} ({{ number_format($percentage, 1) }}%)
                                </span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="{{ $color['bg'] }} h-2 rounded-full transition-all"
                                    style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Distribusi Prodi --}}
    @if (count($prodiDistribution) > 0)
        <div class="mt-6 bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Top 5 Program Studi (Verified)</h2>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    @foreach ($prodiDistribution as $item)
                        @php
                            $maxCount = max(array_column($prodiDistribution, 'total'));
                            $percentage = ($item['total'] / $maxCount) * 100;
                        @endphp
                        <div class="flex items-center gap-3">
                            <div class="w-40 text-sm font-medium text-gray-700 dark:text-gray-300 truncate">
                                {{ $item['prodi'] }}
                            </div>
                            <div class="flex-1">
                                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-6">
                                    <div class="bg-primary-600 h-6 rounded-full flex items-center justify-end px-2 transition-all"
                                        style="width: {{ $percentage }}%">
                                        <span class="text-xs font-bold text-white">{{ $item['total'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</x-filament-panels::page>
