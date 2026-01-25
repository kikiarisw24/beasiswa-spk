@php
    use App\Models\ProfileMatchingResult;
@endphp

<x-filament-panels::page>
    @php
        $data = $this->getViewData();
        $results = $data['results'];
        $stats = $data['stats'];
    @endphp

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 lg:grid-cols-5">
        <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
            <div class="flex items-center gap-3">
                <div class="p-2 rounded-lg bg-primary-100 dark:bg-primary-900/20">
                    <x-filament::icon icon="heroicon-o-users" class="w-5 h-5 text-primary-600 dark:text-primary-400" />
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-600 dark:text-gray-400">Total Peserta</p>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $stats['total_calculated'] }}</p>
                </div>
            </div>
        </div>

        <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
            <div class="flex items-center gap-3">
                <div class="p-2 rounded-lg bg-success-100 dark:bg-success-900/20">
                    <x-filament::icon icon="heroicon-o-arrow-trending-up"
                        class="w-5 h-5 text-success-600 dark:text-success-400" />
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-600 dark:text-gray-400">Skor Tertinggi</p>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">
                        {{ number_format($stats['highest_score'] ?? 0, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
            <div class="flex items-center gap-3">
                <div class="p-2 rounded-lg bg-warning-100 dark:bg-warning-900/20">
                    <x-filament::icon icon="heroicon-o-chart-bar"
                        class="w-5 h-5 text-warning-600 dark:text-warning-400" />
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-600 dark:text-gray-400">Rata-rata</p>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">
                        {{ number_format($stats['average_score'] ?? 0, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
            <div class="flex items-center gap-3">
                <div class="p-2 rounded-lg bg-danger-100 dark:bg-danger-900/20">
                    <x-filament::icon icon="heroicon-o-arrow-trending-down"
                        class="w-5 h-5 text-danger-600 dark:text-danger-400" />
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-600 dark:text-gray-400">Skor Terendah</p>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">
                        {{ number_format($stats['lowest_score'] ?? 0, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="p-4 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
            <div class="flex items-center gap-3">
                <div class="p-2 rounded-lg bg-purple-100 dark:bg-purple-900/20">
                    <x-filament::icon icon="heroicon-o-clock" class="w-5 h-5 text-purple-600 dark:text-purple-400" />
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-600 dark:text-gray-400">Update Terakhir</p>
                    <p class="text-xs font-bold text-gray-900 dark:text-white">
                        {{ $stats['last_calculated'] ? $stats['last_calculated']->format('d M Y') : '-' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Ranking Table --}}
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Ranking Penerima Beasiswa</h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Urutan peserta berdasarkan Final Score
                        tertinggi</p>
                </div>
                <div class="flex items-center gap-2">
                    <x-filament::icon icon="heroicon-o-trophy" class="w-6 h-6 text-warning-500" />
                </div>
            </div>
        </div>

        @if ($results->isEmpty())
            <div class="p-12 text-center">
                <x-filament::icon icon="heroicon-o-trophy" class="w-16 h-16 mx-auto mb-4 text-gray-400" />
                <h3 class="mb-2 text-lg font-semibold text-gray-900 dark:text-white">Belum Ada Ranking</h3>
                <p class="mb-4 text-sm text-gray-600 dark:text-gray-400">Jalankan Profile Matching terlebih dahulu untuk
                    melihat ranking.</p>
                <a href="{{ route('filament.staf.pages.profile-matching') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 transition-colors rounded-lg bg-primary-600 text-white hover:bg-primary-700">
                    <x-filament::icon icon="heroicon-o-calculator" class="w-4 h-4" />
                    Ke Profile Matching
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-900/50">
                        <tr>
                            <th
                                class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-700 uppercase dark:text-gray-300">
                                Rank</th>
                            <th
                                class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-700 uppercase dark:text-gray-300">
                                NIM</th>
                            <th
                                class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-700 uppercase dark:text-gray-300">
                                Nama Lengkap</th>
                            <th
                                class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-700 uppercase dark:text-gray-300">
                                Prodi</th>
                            <th
                                class="px-6 py-4 text-xs font-bold tracking-wider text-left text-gray-700 uppercase dark:text-gray-300">
                                IPK</th>
                            <th
                                class="px-6 py-4 text-xs font-bold tracking-wider text-center text-gray-700 uppercase dark:text-gray-300">
                                Final Score</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($results as $result)
                            <tr
                                class="transition-colors hover:bg-gray-50 dark:hover:bg-gray-700/50 {{ $result->rank <= 3 ? 'bg-yellow-50 dark:bg-yellow-900/10' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($result->rank === 1)
                                        <div class="flex items-center justify-center">
                                            <span class="text-4xl">🥇</span>
                                        </div>
                                    @elseif($result->rank === 2)
                                        <div class="flex items-center justify-center">
                                            <span class="text-4xl">🥈</span>
                                        </div>
                                    @elseif($result->rank === 3)
                                        <div class="flex items-center justify-center">
                                            <span class="text-4xl">🥉</span>
                                        </div>
                                    @else
                                        <span
                                            class="inline-flex items-center justify-center w-8 h-8 font-bold text-gray-900 bg-gray-100 rounded-full dark:bg-gray-700 dark:text-white">
                                            {{ $result->rank }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="text-sm font-medium text-gray-900 dark:text-white">{{ $result->participant->nim }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div>
                                            <div class="text-sm font-semibold text-gray-900 dark:text-white">
                                                {{ $result->participant->nama_lengkap }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">Angkatan
                                                {{ $result->participant->angkatan }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="text-sm text-gray-900 dark:text-white">{{ $result->participant->prodi }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-2 py-1 text-xs font-semibold rounded-full {{ $result->participant->ipk_actual >= 3.5 ? 'bg-success-100 text-success-800 dark:bg-success-900/20 dark:text-success-400' : 'bg-warning-100 text-warning-800 dark:bg-warning-900/20 dark:text-warning-400' }}">
                                        {{ number_format($result->participant->ipk_actual, 2) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    <div class="inline-flex flex-col items-center">
                                        <span
                                            class="text-lg font-bold text-gray-900 dark:text-white">{{ number_format($result->final_score, 2) }}</span>
                                        <div class="flex gap-1 mt-1">
                                            <span
                                                class="px-2 py-0.5 text-xs font-medium text-blue-800 bg-blue-100 rounded dark:bg-blue-900/20 dark:text-blue-400">
                                                CF: {{ number_format($result->cf_score, 2) }}
                                            </span>
                                            <span
                                                class="px-2 py-0.5 text-xs font-medium text-purple-800 bg-purple-100 rounded dark:bg-purple-900/20 dark:text-purple-400">
                                                SF: {{ number_format($result->sf_score, 2) }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Legend --}}
    @if ($results->isNotEmpty())
        <div class="p-4 mt-6 border border-gray-200 rounded-lg bg-gray-50 dark:bg-gray-800 dark:border-gray-700">
            <div class="flex items-start gap-3">
                <x-filament::icon icon="heroicon-o-information-circle"
                    class="flex-shrink-0 w-5 h-5 text-gray-500 mt-0.5" />
                <div class="text-sm text-gray-600 dark:text-gray-400">
                    <p class="mb-3 font-semibold text-gray-900 dark:text-white">Keterangan:</p>
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                        <div class="flex items-center gap-2">
                            <span class="text-2xl">🥇</span>
                            <span>Juara 1 (Skor Tertinggi)</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-2xl">🥈</span>
                            <span>Juara 2</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-2xl">🥉</span>
                            <span>Juara 3</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="px-2 py-1 text-xs font-medium text-blue-800 bg-blue-100 rounded dark:bg-blue-900/20 dark:text-blue-400">CF</span>
                            <span>Core Factor Score (60%)</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="px-2 py-1 text-xs font-medium text-purple-800 bg-purple-100 rounded dark:bg-purple-900/20 dark:text-purple-400">SF</span>
                            <span>Secondary Factor Score (40%)</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex px-3 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full dark:bg-green-900/20 dark:text-green-400">3.50+</span>
                            <span>IPK Tinggi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</x-filament-panels::page>
