<x-filament-panels::page>
    @php
        $data = $this->getViewData();
        $timeline = $data['timeline'];
        $progressStats = $data['progressStats'];
        $recentActivities = $data['recentActivities'];
    @endphp

    {{-- Progress Overview --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Progress Verifikasi</h3>
            <div class="flex items-end gap-2 mb-3">
                <p class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ number_format($progressStats['verification_rate'], 1) }}%</p>
            </div>
            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                <div class="bg-success-600 h-2 rounded-full transition-all"
                    style="width: {{ $progressStats['verification_rate'] }}%"></div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Progress Penilaian</h3>
            <div class="flex items-end gap-2 mb-3">
                <p class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ number_format($progressStats['scoring_progress'], 1) }}%</p>
            </div>
            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                <div class="bg-primary-600 h-2 rounded-full transition-all"
                    style="width: {{ $progressStats['scoring_progress'] }}%"></div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Progress Perhitungan</h3>
            <div class="flex items-end gap-2 mb-3">
                <p class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ number_format($progressStats['calculation_rate'], 1) }}%</p>
            </div>
            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                <div class="bg-purple-600 h-2 rounded-full transition-all"
                    style="width: {{ $progressStats['calculation_rate'] }}%"></div>
            </div>
        </div>
    </div>

    {{-- Timeline --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Timeline Seleksi</h2>
        <div class="space-y-6">
            @foreach ($timeline as $index => $item)
                <div class="flex gap-4">
                    <div class="flex flex-col items-center">
                        <div
                            class="flex items-center justify-center w-12 h-12 rounded-full {{ $item['status'] === 'completed' ? 'bg-success-100 dark:bg-success-900/20' : ($item['status'] === 'in_progress' ? 'bg-warning-100 dark:bg-warning-900/20' : 'bg-gray-100 dark:bg-gray-700') }}">
                            <x-filament::icon :icon="$item['icon']"
                                class="w-6 h-6 {{ $item['status'] === 'completed' ? 'text-success-600 dark:text-success-400' : ($item['status'] === 'in_progress' ? 'text-warning-600 dark:text-warning-400' : 'text-gray-400') }}" />
                        </div>
                        @if ($index < count($timeline) - 1)
                            <div
                                class="w-0.5 h-full {{ $timeline[$index + 1]['status'] !== 'pending' ? 'bg-success-300 dark:bg-success-700' : 'bg-gray-300 dark:bg-gray-700' }} mt-2">
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 pb-8">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-base font-semibold text-gray-900 dark:text-white">{{ $item['step'] }}</h3>
                            <span
                                class="px-3 py-1 text-xs font-semibold rounded-full 
                                {{ $item['status'] === 'completed'
                                    ? 'bg-success-100 text-success-800 dark:bg-success-900/20 dark:text-success-400'
                                    : ($item['status'] === 'in_progress'
                                        ? 'bg-warning-100 text-warning-800 dark:bg-warning-900/20 dark:text-warning-400'
                                        : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400') }}">
                                {{ $item['status'] === 'completed' ? 'Selesai' : ($item['status'] === 'in_progress' ? 'Berlangsung' : 'Menunggu') }}
                            </span>
                        </div>
                        <div class="flex items-center gap-3 mb-3">
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $item['count'] }}</p>
                            @if (isset($item['total']))
                                <p class="text-sm text-gray-600 dark:text-gray-400">dari {{ $item['total'] }}</p>
                            @endif
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="h-2 rounded-full transition-all {{ $item['status'] === 'completed' ? 'bg-success-600' : ($item['status'] === 'in_progress' ? 'bg-warning-600' : 'bg-gray-400') }}"
                                style="width: {{ $item['progress'] }}%"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Recent Activities --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Aktivitas Terkini</h2>
        </div>
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($recentActivities as $activity)
                <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 mt-1">
                            @if ($activity['type'] === 'verification')
                                <div
                                    class="w-8 h-8 rounded-full bg-success-100 dark:bg-success-900/20 flex items-center justify-center">
                                    <x-filament::icon icon="heroicon-o-check-badge"
                                        class="w-4 h-4 text-success-600 dark:text-success-400" />
                                </div>
                            @else
                                <div
                                    class="w-8 h-8 rounded-full bg-purple-100 dark:bg-purple-900/20 flex items-center justify-center">
                                    <x-filament::icon icon="heroicon-o-calculator"
                                        class="w-4 h-4 text-purple-600 dark:text-purple-400" />
                                </div>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $activity['message'] }}</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                oleh <span class="font-medium">{{ $activity['user'] }}</span> •
                                {{ $activity['time']->diffForHumans() }}
                            </p>
                        </div>
                        <div class="flex-shrink-0">
                            <span
                                class="px-2 py-1 text-xs font-medium rounded-full 
                                {{ $activity['status'] === 'verified'
                                    ? 'bg-success-100 text-success-800 dark:bg-success-900/20 dark:text-success-400'
                                    : ($activity['status'] === 'rejected'
                                        ? 'bg-danger-100 text-danger-800 dark:bg-danger-900/20 dark:text-danger-400'
                                        : 'bg-primary-100 text-primary-800 dark:bg-primary-900/20 dark:text-primary-400') }}">
                                {{ ucfirst($activity['status']) }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                    <p>Belum ada aktivitas</p>
                </div>
            @endforelse
        </div>
    </div>
</x-filament-panels::page>
