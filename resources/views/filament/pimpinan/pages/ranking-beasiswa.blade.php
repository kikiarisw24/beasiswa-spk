<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-amber-500 to-orange-500 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">🏆 Ranking Beasiswa</h1>
                    <p class="text-amber-100">Daftar peringkat penerima beasiswa berdasarkan hasil Profile Matching</p>
                </div>
            </div>
        </div>

        {{-- Statistics Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php $stats = $this->getViewData()['statistics']; @endphp

            {{-- Total Peserta --}}
            <div
                class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border-l-4 border-blue-500 p-6 transform hover:scale-105 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Total Peserta</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['total_peserta'] }}</p>
                        <p class="text-xs text-gray-500 mt-1">Terdaftar dalam ranking</p>
                    </div>
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-4 rounded-xl shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Rata-rata Skor --}}
            <div
                class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border-l-4 border-green-500 p-6 transform hover:scale-105 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Rata-rata Skor</p>
                        <p class="text-3xl font-bold text-green-600 dark:text-green-400">{{ $stats['avg_score'] }}</p>
                        <p class="text-xs text-gray-500 mt-1">Nilai tengah keseluruhan</p>
                    </div>
                    <div class="bg-gradient-to-br from-green-500 to-green-600 p-4 rounded-xl shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Skor Tertinggi --}}
            <div
                class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border-l-4 border-yellow-500 p-6 transform hover:scale-105 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Skor Tertinggi</p>
                        <p class="text-3xl font-bold text-yellow-600 dark:text-yellow-400">{{ $stats['highest_score'] }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">Pencapaian terbaik</p>
                    </div>
                    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 p-4 rounded-xl shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Skor Terendah --}}
            <div
                class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border-l-4 border-red-500 p-6 transform hover:scale-105 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Skor Terendah</p>
                        <p class="text-3xl font-bold text-red-600 dark:text-red-400">{{ $stats['lowest_score'] }}</p>
                        <p class="text-xs text-gray-500 mt-1">Nilai minimum</p>
                    </div>
                    <div class="bg-gradient-to-br from-red-500 to-red-600 p-4 rounded-xl shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ranking Table --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl overflow-hidden">
            <div
                class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                    <svg class="w-6 h-6 mr-2 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    Peringkat Penerima Beasiswa
                </h2>
            </div>

            @if (count($this->getViewData()['rankings']) > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-900/50 border-b-2 border-gray-200 dark:border-gray-700">
                                <th class="text-center py-4 px-4 font-bold text-sm text-gray-700 dark:text-gray-300">
                                    Rank</th>
                                <th class="text-left py-4 px-4 font-bold text-sm text-gray-700 dark:text-gray-300">NIM
                                </th>
                                <th class="text-left py-4 px-4 font-bold text-sm text-gray-700 dark:text-gray-300">Nama
                                    Lengkap</th>
                                <th class="text-left py-4 px-4 font-bold text-sm text-gray-700 dark:text-gray-300">
                                    Program Studi</th>
                                <th class="text-center py-4 px-4 font-bold text-sm text-gray-700 dark:text-gray-300">IPK
                                </th>
                                <th class="text-center py-4 px-4 font-bold text-sm text-gray-700 dark:text-gray-300">
                                    Final Score</th>
                                <th class="text-center py-4 px-4 font-bold text-sm text-gray-700 dark:text-gray-300">
                                    Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @foreach ($this->getViewData()['rankings'] as $ranking)
                                <tr
                                    class="hover:bg-amber-50 dark:hover:bg-gray-700/30 transition-colors {{ $ranking['rank'] <= 3 ? 'bg-amber-50/30 dark:bg-amber-900/10' : '' }}">
                                    <td class="py-4 px-4 text-center">
                                        @if ($ranking['rank'] == 1)
                                            <div
                                                class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gradient-to-br from-yellow-400 to-yellow-600 shadow-lg">
                                                <span class="text-2xl">🥇</span>
                                            </div>
                                        @elseif($ranking['rank'] == 2)
                                            <div
                                                class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gradient-to-br from-gray-300 to-gray-400 shadow-lg">
                                                <span class="text-2xl">🥈</span>
                                            </div>
                                        @elseif($ranking['rank'] == 3)
                                            <div
                                                class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gradient-to-br from-orange-400 to-orange-600 shadow-lg">
                                                <span class="text-2xl">🥉</span>
                                            </div>
                                        @else
                                            <span
                                                class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-gray-100 font-bold text-lg">
                                                {{ $ranking['rank'] }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4">
                                        <span
                                            class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $ranking['nim'] }}</span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span
                                            class="text-sm font-semibold text-gray-900 dark:text-white">{{ $ranking['nama'] }}</span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span
                                            class="text-sm text-gray-600 dark:text-gray-400">{{ $ranking['prodi'] }}</span>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400">
                                            {{ $ranking['ipk'] }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <span
                                            class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-bold bg-gradient-to-r from-green-400 to-green-600 text-white shadow">
                                            {{ $ranking['final_score'] }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        @if ($ranking['status'] === 'verified')
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                Verified
                                            </span>
                                        @elseif($ranking['status'] === 'pending')
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                Pending
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                Rejected
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-16 px-6">
                    <svg class="w-20 h-20 mx-auto mb-4 text-gray-300 dark:text-gray-600" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">Belum Ada Data Ranking</h3>
                    <p class="text-gray-500 dark:text-gray-400">Silakan lakukan kalkulasi Profile Matching terlebih
                        dahulu</p>
                </div>
            @endif
        </div>
    </div>
</x-filament-panels::page>
