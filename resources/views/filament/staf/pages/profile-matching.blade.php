@php
    use App\Models\ProfileMatchingResult;
@endphp

<x-filament-panels::page>
    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-3">
        <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Peserta Verified</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">
                        {{ number_format($stats['total_participants']) }}
                    </p>
                </div>
                <div class="p-3 bg-blue-100 rounded-full dark:bg-blue-900">
                    <x-heroicon-o-user-group class="w-6 h-6 text-blue-600 dark:text-blue-400" />
                </div>
            </div>
        </div>

        <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Sudah Dihitung</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">
                        {{ number_format($stats['calculated']) }}
                    </p>
                </div>
                <div class="p-3 bg-green-100 rounded-full dark:bg-green-900">
                    <x-heroicon-o-check-circle class="w-6 h-6 text-green-600 dark:text-green-400" />
                </div>
            </div>
        </div>

        <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Terakhir Dihitung</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">
                        @if ($stats['last_calculated'])
                            {{ $stats['last_calculated']->diffForHumans() }}
                            <span class="block mt-1 text-xs text-gray-500 dark:text-gray-400">
                                {{ $stats['last_calculated']->format('d/m/Y H:i') }}
                            </span>
                        @else
                            <span class="text-gray-500 dark:text-gray-400">Belum pernah</span>
                        @endif
                    </p>
                </div>
                <div class="p-3 bg-purple-100 rounded-full dark:bg-purple-900">
                    <x-heroicon-o-clock class="w-6 h-6 text-purple-600 dark:text-purple-400" />
                </div>
            </div>
        </div>
    </div>

    {{-- Results Table --}}
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
        <div class="p-6">
            <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                Hasil Perhitungan Profile Matching
            </h3>

            @if ($results->isEmpty())
                <div class="py-12 text-center">
                    <x-heroicon-o-calculator class="w-16 h-16 mx-auto mb-4 text-gray-400 dark:text-gray-600" />
                    <p class="mb-2 text-gray-600 dark:text-gray-400">Belum ada hasil perhitungan</p>
                    <p class="text-sm text-gray-500 dark:text-gray-500">
                        Klik tombol "Jalankan Perhitungan" di atas untuk memulai
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs uppercase bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-gray-700 dark:text-gray-300">Rank</th>
                                <th scope="col" class="px-6 py-3 text-gray-700 dark:text-gray-300">Nama Peserta</th>
                                <th scope="col" class="px-6 py-3 text-gray-700 dark:text-gray-300">NIM</th>
                                <th scope="col" class="px-6 py-3 text-gray-700 dark:text-gray-300">CF Score</th>
                                <th scope="col" class="px-6 py-3 text-gray-700 dark:text-gray-300">SF Score</th>
                                <th scope="col" class="px-6 py-3 text-gray-700 dark:text-gray-300">Final Score</th>
                                <th scope="col" class="px-6 py-3 text-gray-700 dark:text-gray-300">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($results as $result)
                                <tr
                                    class="bg-white border-b hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4">
                                        @if ($result->rank == 1)
                                            <span
                                                class="inline-flex items-center justify-center w-8 h-8 font-bold text-yellow-800 bg-yellow-100 rounded-full dark:bg-yellow-900 dark:text-yellow-300">
                                                {{ $result->rank }}
                                            </span>
                                        @elseif($result->rank == 2)
                                            <span
                                                class="inline-flex items-center justify-center w-8 h-8 font-bold text-gray-800 bg-gray-100 rounded-full dark:bg-gray-700 dark:text-gray-300">
                                                {{ $result->rank }}
                                            </span>
                                        @elseif($result->rank == 3)
                                            <span
                                                class="inline-flex items-center justify-center w-8 h-8 font-bold text-orange-800 bg-orange-100 rounded-full dark:bg-orange-900 dark:text-orange-300">
                                                {{ $result->rank }}
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center justify-center w-8 h-8 font-bold text-blue-800 bg-blue-100 rounded-full dark:bg-blue-900 dark:text-blue-300">
                                                {{ $result->rank }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                        {{ $result->participant->nama_lengkap }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                        {{ $result->participant->nim }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                        {{ number_format($result->final_score, 2) }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                        {{ number_format($result->final_score, 2) }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="font-semibold text-green-600 dark:text-green-400">
                                            {{ number_format($result->final_score, 2) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($result->rank <= 10)
                                            <span
                                                class="px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full dark:bg-green-900 dark:text-green-300">
                                                Lolos
                                            </span>
                                        @else
                                            <span
                                                class="px-2 py-1 text-xs font-semibold text-gray-800 bg-gray-100 rounded-full dark:bg-gray-700 dark:text-gray-300">
                                                Tidak Lolos
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Summary Info --}}
                <div class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-700">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Menampilkan <span class="font-semibold">{{ $results->count() }}</span> hasil perhitungan
                    </p>
                </div>
            @endif
        </div>
    </div>

    {{-- Info Box --}}
    <div class="p-4 mt-6 border border-blue-200 rounded-lg bg-blue-50 dark:bg-blue-900/20 dark:border-blue-800">
        <div class="flex">
            <div class="flex-shrink-0">
                <x-heroicon-o-information-circle class="w-5 h-5 text-blue-600 dark:text-blue-400" />
            </div>
            <div class="ml-3">
                <h4 class="text-sm font-medium text-blue-900 dark:text-blue-300">Informasi Perhitungan</h4>
                <div class="mt-2 text-sm text-blue-700 dark:text-blue-400">
                    <ul class="space-y-1 list-disc list-inside">
                        <li>CF Score = Nilai Core Factor (faktor inti)</li>
                        <li>SF Score = Nilai Secondary Factor (faktor pendukung)</li>
                        <li>Final Score = (60% × CF) + (40% × SF)</li>
                        <li>Ranking ditentukan berdasarkan Final Score tertinggi</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
