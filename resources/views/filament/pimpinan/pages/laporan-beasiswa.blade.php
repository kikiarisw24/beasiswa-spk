<x-filament-panels::page>
    @php
        $summary = $summary ?? [];
        $topPerformers = $topPerformers ?? [];
        $finalResults = $finalResults ?? [];
        $criteriaAnalysis = $criteriaAnalysis ?? [];
        $prodiAnalysis = $prodiAnalysis ?? [];
    @endphp

    {{-- ================= SUMMARY CARDS ================= --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <x-filament::card>
            <p class="text-sm text-gray-500">Total Pendaftar</p>
            <p class="text-3xl font-bold">{{ $summary['total_pendaftar'] }}</p>
            <p class="text-xs text-gray-400">
                {{ $summary['pending'] }} Pending · {{ $summary['verified'] }} Verified
            </p>
        </x-filament::card>

        <x-filament::card>
            <p class="text-sm text-gray-500">Sudah Dihitung</p>
            <p class="text-3xl font-bold">{{ $summary['calculated'] }}</p>
            <p class="text-xs text-gray-400">
                Dari {{ $summary['verified'] }} peserta terverifikasi
            </p>
        </x-filament::card>

        <x-filament::card>
            <p class="text-sm text-gray-500">Rata-rata IPK</p>
            <p class="text-3xl font-bold">
                {{ number_format($summary['avg_ipk'] ?? 0, 2) }}
            </p>
        </x-filament::card>

        <x-filament::card>
            <p class="text-sm text-gray-500">Avg Final Score</p>
            <p class="text-3xl font-bold">
                {{ number_format($summary['avg_final_score'] ?? 0, 2) }}
            </p>
        </x-filament::card>
    </div>

    {{-- ================= TOP 5 ================= --}}
    <x-filament::card class="mb-6">
        <h2 class="text-lg font-bold mb-4">🏆 Top 5 Peserta Terbaik</h2>
        @foreach ($topPerformers as $i => $p)
            <div class="flex justify-between border-b py-2">
                <div>
                    <p class="font-semibold">{{ $p['participant']['nama_lengkap'] }}</p>
                    <p class="text-xs text-gray-500">
                        {{ $p['participant']['nim'] }} · {{ $p['participant']['prodi'] }}
                    </p>
                </div>
                <span class="font-bold">
                    {{ number_format($p['final_score'], 2) }}
                </span>
            </div>
        @endforeach
    </x-filament::card>

    {{-- ================= TABEL REKAP (INTI) ================= --}}
    <x-filament::card class="mb-6">
        <h2 class="text-lg font-bold mb-4">Rekap Hasil Seleksi Beasiswa</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 dark:bg-gray-700">
                    <tr>
                        <th class="p-2">No</th>
                        <th class="p-2 text-left">NIM</th>
                        <th class="p-2 text-left">Nama</th>
                        <th class="p-2 text-left">Prodi</th>
                        <th class="p-2 text-center">IPK</th>
                        <th class="p-2 text-center">Skor</th>
                        <th class="p-2 text-center">Rank</th>
                        <th class="p-2 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($finalResults as $i => $row)
                        <tr class="border-b">
                            <td class="p-2 text-center">{{ $i + 1 }}</td>
                            <td class="p-2">{{ $row['nim'] }}</td>
                            <td class="p-2 font-semibold">{{ $row['nama'] }}</td>
                            <td class="p-2">{{ $row['prodi'] }}</td>
                            <td class="p-2 text-center">{{ number_format($row['ipk'], 2) }}</td>
                            <td class="p-2 text-center">{{ number_format($row['final_score'], 2) }}</td>
                            <td class="p-2 text-center">{{ $row['rank'] }}</td>
                            <td class="p-2 text-center">
                                <span
                                    class="px-2 py-1 rounded-full text-xs font-bold
                            {{ $row['status'] == 'Direkomendasikan' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $row['status'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-filament::card>

    {{-- ================= INFO ================= --}}
    <x-filament::card>
        <p class="font-semibold mb-1">Informasi Laporan</p>
        <p class="text-sm text-gray-600">
            Dashboard ini menyajikan hasil akhir seleksi beasiswa berdasarkan perhitungan sistem
            pendukung keputusan. Data digunakan sebagai dasar rekomendasi pimpinan.
        </p>
    </x-filament::card>

</x-filament-panels::page>
