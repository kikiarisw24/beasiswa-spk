@php
    use App\Models\User;
    use App\Models\Scholarship;
@endphp

<x-filament-panels::page>
    @php
        $data = $this->getViewData();
        $stats = $data['stats'];
        $topRanking = $data['topRanking'];
        $usersByRole = $data['usersByRole'];
        $recentScholarships = $data['recentScholarships'];
    @endphp

    {{-- Welcome Header --}}
    <div class="mb-6 bg-gradient-to-r from-primary-600 to-primary-800 rounded-lg shadow-lg p-6 text-white">
        <h2 class="text-2xl font-bold mb-2">Selamat Datang, Administrator</h2>
        <p class="text-primary-100">Panel kontrol sistem Beasiswa Berdampak</p>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Users</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['total_users'] }}</p>
                </div>
                <div class="bg-primary-100 dark:bg-primary-900/20 p-3 rounded-lg">
                    <x-filament::icon icon="heroicon-o-users" class="w-6 h-6 text-primary-600 dark:text-primary-400" />
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Beasiswa</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['total_beasiswa'] }}</p>
                </div>
                <div class="bg-success-100 dark:bg-success-900/20 p-3 rounded-lg">
                    <x-filament::icon icon="heroicon-o-academic-cap"
                        class="w-6 h-6 text-success-600 dark:text-success-400" />
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Peserta</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['total_participants'] }}
                    </p>
                    <p class="text-xs text-success-600 dark:text-success-400 mt-1">{{ $stats['verified_participants'] }}
                        verified</p>
                </div>
                <div class="bg-warning-100 dark:bg-warning-900/20 p-3 rounded-lg">
                    <x-filament::icon icon="heroicon-o-user-group"
                        class="w-6 h-6 text-warning-600 dark:text-warning-400" />
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Kriteria</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['total_criteria'] }}</p>
                </div>
                <div class="bg-purple-100 dark:bg-purple-900/20 p-3 rounded-lg">
                    <x-filament::icon icon="heroicon-o-clipboard-document-list"
                        class="w-6 h-6 text-purple-600 dark:text-purple-400" />
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Aksi Cepat</h2>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('filament.admin.resources.users.index') }}"
                class="flex flex-col items-center p-4 rounded-lg border-2 border-gray-200 dark:border-gray-700 hover:border-primary-500 hover:bg-primary-50 dark:hover:bg-primary-900/10 transition-all group">
                <div class="bg-primary-500 p-3 rounded-lg mb-3 group-hover:scale-110 transition-transform">
                    <x-filament::icon icon="heroicon-o-users" class="w-6 h-6 text-white" />
                </div>
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Kelola Users</span>
            </a>

            <a href="{{ route('filament.admin.resources.scholarships.index') }}"
                class="flex flex-col items-center p-4 rounded-lg border-2 border-gray-200 dark:border-gray-700 hover:border-success-500 hover:bg-success-50 dark:hover:bg-success-900/10 transition-all group">
                <div class="bg-success-500 p-3 rounded-lg mb-3 group-hover:scale-110 transition-transform">
                    <x-filament::icon icon="heroicon-o-academic-cap" class="w-6 h-6 text-white" />
                </div>
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Kelola Beasiswa</span>
            </a>

            <a href="{{ \App\Filament\Admin\Resources\CriteriaResource::getUrl('index') }}"
                class="flex flex-col items-center p-4 rounded-lg border-2 border-gray-200 dark:border-gray-700 hover:border-warning-500 hover:bg-warning-50 dark:hover:bg-warning-900/10 transition-all group">
                <div class="bg-warning-500 p-3 rounded-lg mb-3 group-hover:scale-110 transition-transform">
                    <x-filament::icon icon="heroicon-o-clipboard-document-list" class="w-6 h-6 text-white" />
                </div>
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Kelola Kriteria</span>
            </a>

            <a href="{{ route('filament.admin.pages.ranking-beasiswa') }}"
                class="flex flex-col items-center p-4 rounded-lg border-2 border-gray-200 dark:border-gray-700 hover:border-purple-500 hover:bg-purple-50 dark:hover:bg-purple-900/10 transition-all group">
                <div class="bg-purple-500 p-3 rounded-lg mb-3 group-hover:scale-110 transition-transform">
                    <x-filament::icon icon="heroicon-o-trophy" class="w-6 h-6 text-white" />
                </div>
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Lihat Ranking</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Top 5 Ranking --}}
        {{-- Top 5 Ranking Widget --}}
        <div
            class="overflow-hidden bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">🏆 Top 5 Ranking</h3>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Peringkat tertinggi berdasarkan Final Score</p>
            </div>

            @if (empty($topRanking))
                <div class="p-12 text-center">
                    <div class="flex flex-col items-center gap-3">
                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z">
                            </path>
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">Belum Ada Ranking</p>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Jalankan Profile Matching terlebih
                                dahulu</p>
                        </div>
                    </div>
                </div>
            @else
                <div class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach ($topRanking as $item)
                        <div
                            class="p-4 transition-colors hover:bg-gray-50 dark:hover:bg-gray-700/30 {{ $item['rank'] <= 3 ? 'bg-yellow-50/30 dark:bg-yellow-900/10' : '' }}">
                            <div class="flex items-start gap-4">
                                {{-- Rank dengan Emoji --}}
                                <div class="flex-shrink-0">
                                    @if ($item['rank'] === 1)
                                        <div class="flex items-center justify-center w-12 h-12">
                                            <span class="text-4xl">🥇</span>
                                        </div>
                                    @elseif($item['rank'] === 2)
                                        <div class="flex items-center justify-center w-12 h-12">
                                            <span class="text-4xl">🥈</span>
                                        </div>
                                    @elseif($item['rank'] === 3)
                                        <div class="flex items-center justify-center w-12 h-12">
                                            <span class="text-4xl">🥉</span>
                                        </div>
                                    @else
                                        <div
                                            class="flex items-center justify-center w-12 h-12 text-lg font-bold text-gray-700 bg-gray-100 rounded-full dark:bg-gray-700 dark:text-gray-300">
                                            {{ $item['rank'] }}
                                        </div>
                                    @endif
                                </div>

                                {{-- Info Peserta --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="flex-1">
                                            <h4 class="text-base font-semibold text-gray-900 dark:text-white">
                                                {{ $item['nama'] }}
                                            </h4>
                                            <div class="flex flex-wrap items-center gap-2 mt-1">
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 text-xs font-medium text-gray-700 bg-gray-100 rounded dark:bg-gray-700 dark:text-gray-300">
                                                    {{ $item['nim'] }}
                                                </span>
                                                <span class="text-xs text-gray-600 dark:text-gray-400">•</span>
                                                <span class="text-xs text-gray-600 dark:text-gray-400">
                                                    {{ $item['prodi'] }}
                                                </span>
                                            </div>

                                            {{-- IPK dan Scores --}}
                                            <div class="flex flex-wrap items-center gap-2 mt-2">
                                                <span
                                                    class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded {{ (float) $item['ipk'] >= 3.5 ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400' }}">
                                                    📚 IPK: {{ $item['ipk'] }}
                                                </span>
                                                <span
                                                    class="inline-flex items-center px-2 py-1 text-xs font-medium text-blue-800 bg-blue-100 rounded dark:bg-blue-900/20 dark:text-blue-400">
                                                    CF: {{ $item['cf_score'] }}
                                                </span>
                                                <span
                                                    class="inline-flex items-center px-2 py-1 text-xs font-medium text-purple-800 bg-purple-100 rounded dark:bg-purple-900/20 dark:text-purple-400">
                                                    SF: {{ $item['sf_score'] }}
                                                </span>
                                            </div>
                                        </div>

                                        {{-- Final Score --}}
                                        <div class="flex-shrink-0 text-right">
                                            <div class="text-2xl font-bold text-gray-900 dark:text-white">
                                                {{ $item['final_score'] }}
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                Final Score
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Footer dengan Link ke Ranking Lengkap --}}
                <div class="p-4 border-t border-gray-200 bg-gray-50 dark:bg-gray-900/50 dark:border-gray-700">
                    <a href="{{ route('filament.admin.pages.ranking-beasiswa') }}"
                        class="inline-flex items-center gap-2 text-sm font-medium text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300">
                        Lihat Ranking Lengkap
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </a>
                </div>
            @endif
        </div>

        {{-- Users by Role --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Users by Role</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach ($usersByRole as $item)
                        @php
                            $maxTotal = max(array_column($usersByRole, 'total'));
                            $percentage = $maxTotal > 0 ? ($item['total'] / $maxTotal) * 100 : 0;
                        @endphp
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span
                                    class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $item['role'] }}</span>
                                <span
                                    class="text-sm font-bold text-primary-600 dark:text-primary-400">{{ $item['total'] }}
                                    users</span>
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
    </div>

    {{-- Recent Scholarships --}}
    <div class="mt-6 bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Beasiswa Terbaru</h2>
                <a href="{{ route('filament.admin.resources.scholarships.index') }}"
                    class="text-sm font-medium text-primary-600 hover:text-primary-700 dark:text-primary-400">
                    Lihat Semua →
                </a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-900/50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                            Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                            Nama Beasiswa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                            Kuota</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                            Pendaftar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                            Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                            Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($recentScholarships as $scholarship)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800 dark:bg-primary-900/20 dark:text-primary-400">
                                    {{ $scholarship['kode'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">
                                {{ $scholarship['nama'] }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-warning-100 text-warning-800 dark:bg-warning-900/20 dark:text-warning-400">
                                    {{ $scholarship['kuota'] }} peserta
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-info-100 text-info-800 dark:bg-info-900/20 dark:text-info-400">
                                    {{ $scholarship['pendaftar'] }} orang
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($scholarship['status'] === 'aktif')
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-success-100 text-success-800 dark:bg-success-900/20 dark:text-success-400">
                                        <svg class="mr-1 w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        Aktif
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-900/20 dark:text-gray-400">
                                        <svg class="mr-1 w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                                {{ $scholarship['created_at'] }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                Belum ada beasiswa
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-filament-panels::page>
