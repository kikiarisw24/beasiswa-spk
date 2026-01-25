@php
    use App\Models\Participant;
@endphp

<x-filament-panels::page>
    @php
        $data = $this->getViewData();
        $stats = $data['stats'];
        $recentParticipants = $data['recentParticipants'];
        $criteriaProgress = $data['criteriaProgress'];
    @endphp

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @foreach ($stats as $stat)
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ $stat['label'] }}</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $stat['value'] }}</p>
                        <p
                            class="text-sm text-{{ $stat['color'] }}-600 dark:text-{{ $stat['color'] }}-400 mt-1 font-medium">
                            {{ $stat['description'] }}
                        </p>
                    </div>
                    <div class="bg-{{ $stat['color'] }}-100 dark:bg-{{ $stat['color'] }}-900/20 p-3 rounded-lg">
                        <x-filament::icon :icon="$stat['icon']"
                            class="w-6 h-6 text-{{ $stat['color'] }}-600 dark:text-{{ $stat['color'] }}-400" />
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Quick Actions --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Aksi Cepat</h2>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('filament.staf.resources.participants.index') }}"
                class="flex flex-col items-center p-4 rounded-lg border-2 border-gray-200 dark:border-gray-700 hover:border-success-500 hover:bg-success-50 dark:hover:bg-success-900/10 transition-all group">
                <div class="bg-success-500 p-3 rounded-lg mb-3 group-hover:scale-110 transition-transform">
                    <x-filament::icon icon="heroicon-o-check-circle" class="w-6 h-6 text-white" />
                </div>
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Verifikasi Peserta</span>
            </a>

            <a href="{{ route('filament.staf.resources.participant-scores.index') }}"
                class="flex flex-col items-center p-4 rounded-lg border-2 border-gray-200 dark:border-gray-700 hover:border-primary-500 hover:bg-primary-50 dark:hover:bg-primary-900/10 transition-all group">
                <div class="bg-primary-500 p-3 rounded-lg mb-3 group-hover:scale-110 transition-transform">
                    <x-filament::icon icon="heroicon-o-document-text" class="w-6 h-6 text-white" />
                </div>
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Input Nilai</span>
            </a>

            <a href="{{ route('filament.staf.pages.profile-matching') }}"
                class="flex flex-col items-center p-4 rounded-lg border-2 border-gray-200 dark:border-gray-700 hover:border-purple-500 hover:bg-purple-50 dark:hover:bg-purple-900/10 transition-all group">
                <div class="bg-purple-500 p-3 rounded-lg mb-3 group-hover:scale-110 transition-transform">
                    <x-filament::icon icon="heroicon-o-chart-bar" class="w-6 h-6 text-white" />
                </div>
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Profile Matching</span>
            </a>

            <a href="{{ route('filament.staf.pages.ranking') }}"
                class="flex flex-col items-center p-4 rounded-lg border-2 border-gray-200 dark:border-gray-700 hover:border-warning-500 hover:bg-warning-50 dark:hover:bg-warning-900/10 transition-all group">
                <div class="bg-warning-500 p-3 rounded-lg mb-3 group-hover:scale-110 transition-transform">
                    <x-filament::icon icon="heroicon-o-trophy" class="w-6 h-6 text-white" />
                </div>
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Lihat Ranking</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Participants --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Peserta Terbaru</h2>
                </div>
            </div>
            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($recentParticipants as $participant)
                    <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <h3 class="font-semibold text-gray-900 dark:text-white">{{ $participant['name'] }}
                                    </h3>
                                    @php
                                        $statusConfig = [
                                            'pending' => [
                                                'label' => 'Pending',
                                                'class' =>
                                                    'bg-warning-100 text-warning-800 dark:bg-warning-900/20 dark:text-warning-400',
                                            ],
                                            'verified' => [
                                                'label' => 'Verified',
                                                'class' =>
                                                    'bg-success-100 text-success-800 dark:bg-success-900/20 dark:text-success-400',
                                            ],
                                            'rejected' => [
                                                'label' => 'Rejected',
                                                'class' =>
                                                    'bg-danger-100 text-danger-800 dark:bg-danger-900/20 dark:text-danger-400',
                                            ],
                                        ];
                                        $status = $statusConfig[$participant['status']] ?? $statusConfig['pending'];
                                    @endphp
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $status['class'] }}">
                                        {{ $status['label'] }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-4 text-sm text-gray-600 dark:text-gray-400">
                                    <span>NIM: {{ $participant['nim'] }}</span>
                                    <span>IPK: {{ $participant['ipk'] }}</span>
                                </div>
                            </div>
                            <div class="text-right ml-4">
                                <p class="text-xs text-gray-500 dark:text-gray-500">{{ $participant['created_at'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                        <x-filament::icon icon="heroicon-o-users" class="w-12 h-12 mx-auto mb-2 opacity-50" />
                        <p>Belum ada peserta</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Criteria Progress --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-2">
                    <x-filament::icon icon="heroicon-o-chart-bar" class="w-5 h-5 text-gray-600 dark:text-gray-400" />
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Progress Penilaian Kriteria</h2>
                </div>
            </div>
            <div class="p-6">
                @forelse($criteriaProgress as $progress)
                    <div class="mb-6 last:mb-0">
                        <div class="flex items-center justify-between mb-2">
                            <span
                                class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $progress['name'] }}</span>
                            <span class="text-sm text-gray-600 dark:text-gray-400">
                                {{ $progress['completed'] }}/{{ $progress['total'] }}
                                ({{ $progress['percentage'] }}%)
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                            <div class="bg-primary-600 dark:bg-primary-500 h-3 rounded-full transition-all"
                                style="width: {{ $progress['percentage'] }}%">
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-500 dark:text-gray-400 py-8">
                        <x-filament::icon icon="heroicon-o-chart-bar" class="w-12 h-12 mx-auto mb-2 opacity-50" />
                        <p>Belum ada kriteria</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Info Alert --}}
    @if (Participant::where('status', 'pending')->count() > 0)
        <div class="mt-6 bg-primary-50 dark:bg-primary-900/20 border-l-4 border-primary-500 p-4 rounded-lg">
            <div class="flex items-start">
                <x-filament::icon icon="heroicon-o-information-circle"
                    class="w-5 h-5 text-primary-500 mt-0.5 mr-3 flex-shrink-0" />
                <div>
                    <h3 class="font-semibold text-primary-900 dark:text-primary-100 mb-1">Info Penting</h3>
                    <p class="text-sm text-primary-800 dark:text-primary-200">
                        Ada <strong>{{ Participant::where('status', 'pending')->count() }} peserta</strong> yang
                        menunggu verifikasi.
                        Fitur verifikasi dan penilaian akan segera hadir.
                    </p>
                </div>
            </div>
        </div>
    @endif
</x-filament-panels::page>
