<x-filament-panels::page>
    <div class="space-y-6">

        {{-- Header Banner --}}
        <div class="bg-gradient-to-r from-warning-600 to-warning-800 rounded-lg shadow-lg p-6 text-white">
            <h2 class="text-2xl font-bold mb-1">🏆 Ranking Beasiswa Berdampak</h2>
            <p class="text-warning-100">Hasil perhitungan Profile Matching</p>
        </div>

        {{-- CARD RINGKAS --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <x-filament::card>
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Total Peserta</div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ \App\Models\Participant::count() }}
                        </div>
                    </div>
                    <div class="bg-primary-100 dark:bg-primary-900/20 p-3 rounded-lg">
                        <x-filament::icon icon="heroicon-o-users"
                            class="w-6 h-6 text-primary-600 dark:text-primary-400" />
                    </div>
                </div>
            </x-filament::card>

            <x-filament::card>
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Terverifikasi</div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ \App\Models\Participant::where('status', 'verified')->count() }}
                        </div>
                    </div>
                    <div class="bg-success-100 dark:bg-success-900/20 p-3 rounded-lg">
                        <x-filament::icon icon="heroicon-o-check-circle"
                            class="w-6 h-6 text-success-600 dark:text-success-400" />
                    </div>
                </div>
            </x-filament::card>

            <x-filament::card>
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Total Beasiswa</div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ \App\Models\Scholarship::where('status', 'aktif')->count() }}
                        </div>
                    </div>
                    <div class="bg-warning-100 dark:bg-warning-900/20 p-3 rounded-lg">
                        <x-filament::icon icon="heroicon-o-academic-cap"
                            class="w-6 h-6 text-warning-600 dark:text-warning-400" />
                    </div>
                </div>
            </x-filament::card>

            <x-filament::card>
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Ranking Tersedia</div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ \App\Models\ProfileMatchingResult::count() }}
                        </div>
                    </div>
                    <div class="bg-purple-100 dark:bg-purple-900/20 p-3 rounded-lg">
                        <x-filament::icon icon="heroicon-o-chart-bar"
                            class="w-6 h-6 text-purple-600 dark:text-purple-400" />
                    </div>
                </div>
            </x-filament::card>
        </div>

        {{-- Info Perhitungan --}}
        @php
            $latestCalculation = \App\Models\ProfileMatchingResult::latest('calculated_at')->first();
        @endphp

        @if ($latestCalculation)
            <x-filament::card>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="bg-info-100 dark:bg-info-900/20 p-2 rounded-lg">
                            <x-filament::icon icon="heroicon-o-information-circle"
                                class="w-5 h-5 text-info-600 dark:text-info-400" />
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-900 dark:text-white">Terakhir Dihitung</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $latestCalculation->calculated_at->format('d F Y, H:i') }}
                                oleh {{ $latestCalculation->calculator?->name ?? 'System' }}
                            </div>
                        </div>
                    </div>

                    <x-filament::badge color="success">
                        <x-filament::icon icon="heroicon-o-check-badge" class="w-4 h-4 mr-1" />
                        Data Aktif
                    </x-filament::badge>
                </div>
            </x-filament::card>
        @endif

        {{-- TABEL RANKING --}}
        <x-filament::card>
            <div class="mb-4">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <x-filament::icon icon="heroicon-o-trophy" class="w-5 h-5 text-warning-500" />
                    Daftar Ranking Mahasiswa
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Ranking berdasarkan perhitungan metode Profile Matching
                </p>
            </div>

            {{ $this->table }}
        </x-filament::card>

    </div>
</x-filament-panels::page>
