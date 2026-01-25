@php
    use App\Models\ProfileMatchingResult;
@endphp

<x-filament-panels::page>
    @php
        $data = $this->getViewData();
        $results = $data['results'];
        $stats = $data['stats'];
    @endphp

    {{-- Stats Overview --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Total Ranking</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_calculated'] }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Tertinggi</p>
            <p class="text-2xl font-bold text-success-600 dark:text-success-400">
                {{ number_format($stats['highest_score'] ?? 0, 2) }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Terendah</p>
            <p class="text-2xl font-bold text-danger-600 dark:text-danger-400">
                {{ number_format($stats['lowest_score'] ?? 0, 2) }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Rata-rata</p>
            <p class="text-2xl font-bold text-warning-600 dark:text-warning-400">
                {{ number_format($stats['average_score'] ?? 0, 2) }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Median</p>
            <p class="text-2xl font-bold text-primary-600 dark:text-primary-400">
                {{ number_format($stats['median_score'] ?? 0, 2) }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <p class="text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Update Terakhir</p>
            <p class="text-xs font-bold text-gray-900 dark:text-white mt-1">
                {{ $stats['last_calculated'] ? $stats['last_calculated']->format('d M Y') : '-' }}
            </p>
        </div>
    </div>

    {{-- Ranking Table --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                        <x-filament::icon icon="heroicon-o-trophy" class="w-5 h-5 text-warning-500" />
                        Ranking Penerima Beasiswa
                    </h2>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Hasil perhitungan Profile Matching - Read
                        Only</p>
                </div>
            </div>
        </div>

        @if ($results->isEmpty())
            <div class="p-12 text-center">
                <x-filament::icon icon="heroicon-o-trophy" class="w-16 h-16 mx-auto mb-4 text-gray-400" />
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Belum Ada Ranking</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">Ranking akan muncul setelah staf menjalankan
                    perhitungan Profile Matching.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-900/50">
                        <tr>
                            <th
                                class="px-6 py-4 text-left text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">
                                Rank</th>
                            <th
                                class="px-6 py-4 text-left text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">
                                NIM</th>
                            <th
                                class="px-6 py-4 text-left text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">
                                Nama</th>
                            <th
                                class="px-6 py-4 text-left text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">
                                Prodi</th>
                            <th
                                class="px-6 py-4 text-left text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">
                                Angkatan</th>
                            <th
                                class="px-6 py-4 text-center text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">
                                IPK</th>
                            <th
                                class="px-6 py-4 text-center text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">
                                CF Score</th>
                            <th
                                class="px-6 py-4 text-center text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">
                                SF Score</th>
                            <th
                                class="px-6 py-4 text-center text-xs font-bold text-gray-700 dark:text-gray-300 uppercase">
                                Final Score</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($results as $result)
                            <tr
                                class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors {{ $result->rank <= 10 ? 'bg-yellow-50/30 dark:bg-yellow-900/5' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($result->rank === 1)
                                        <div class="flex items-center gap-2">
                                            <x-filament::icon icon="heroicon-s-trophy"
                                                class="w-7 h-7 text-yellow-500" />
                                        </div>
                                    @elseif($result->rank === 2)
                                        <div class="flex items-center gap-2">
                                            <x-filament::icon icon="heroicon-s-trophy" class="w-6 h-6 text-gray-400" />
                                        </div>
                                    @elseif($result->rank === 3)
                                        <div class="flex items-center gap-2">
                                            <x-filament::icon icon="heroicon-s-trophy"
                                                class="w-6 h-6 text-orange-600" />
                                        </div>
                                    @else
                                        <span
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-full {{ $result->rank <= 10 ? 'bg-warning-100 text-warning-800 dark:bg-warning-900/20 dark:text-warning-400' : 'bg-gray-100 dark:bg-gray-700' }} text-gray-900 dark:text-white font-bold text-sm">
                                            {{ $result->rank }}
                                        </span>
                                    @endif
                                </td>
                                <td
                                    class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $result->participant->nim }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-gray-900 dark:text-white">
                                        {{ $result->participant->nama_lengkap }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                    {{ $result->participant->prodi }}
                                </td>
                                <td
                                    class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300 text-center">
                                    {{ $result->participant->angkatan }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span
                                        class="px-2 py-1 text-xs font-semibold rounded-full {{ $result->participant->ipk >= 3.5 ? 'bg-success-100 text-success-800 dark:bg-success-900/20 dark:text-success-400' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300' }}">
                                        {{ number_format($result->participant->ipk, 2) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span
                                        class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-400">
                                        {{ number_format($result->cf_score, 2) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span
                                        class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800 dark:bg-purple-900/20 dark:text-purple-400">
                                        {{ number_format($result->sf_score, 2) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span
                                        class="px-3 py-1.5 text-sm font-bold rounded-full bg-success-100 text-success-800 dark:bg-success-900/20 dark:text-success-400">
                                        {{ number_format($result->final_score, 4) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Info --}}
    @if ($results->isNotEmpty())
        <div class="mt-6 bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 p-4 rounded-lg">
            <div class="flex items-start gap-3">
                <x-filament::icon icon="heroicon-o-information-circle"
                    class="w-5 h-5 text-blue-500 mt-0.5 flex-shrink-0" />
                <div class="text-sm text-blue-800 dark:text-blue-200">
                    <p class="font-semibold mb-2">Informasi Ranking:</p>
                    <ul class="space-y-1 list-disc list-inside">
                        <li>Top 10 peserta ditandai dengan highlight kuning</li>
                        <li>Ranking ditentukan berdasarkan Final Score tertinggi</li>
                        <li>Final Score = (60% × CF Score) + (40% × SF Score)</li>
                        <li>Data ini bersifat <strong>Read-Only</strong> untuk pimpinan</li>
                    </ul>
                </div>
            </div>
        </div>
    @endif
</x-filament-panels::page>
