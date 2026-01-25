<?php

namespace App\Filament\Mahasiswa\Resources\ParticipantCriteriaScoreResource\Pages;

use App\Filament\Mahasiswa\Resources\ParticipantCriteriaScoreResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class ViewParticipantCriteriaScore extends ViewRecord
{
    protected static string $resource = ParticipantCriteriaScoreResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->label('Edit Data'),
        ];
    }

    public function getTitle(): string
    {
        return 'Detail Persyaratan Beasiswa';
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Beasiswa')
                    ->schema([
                        Infolists\Components\TextEntry::make('participantScholarship.scholarship.nama_beasiswa')
                            ->label('Nama Beasiswa')
                            ->size('lg')
                            ->weight('bold')
                            ->color('primary'),

                        Infolists\Components\TextEntry::make('participantScholarship.scholarship.kode_beasiswa')
                            ->label('Kode Beasiswa')
                            ->badge()
                            ->color('info'),

                        Infolists\Components\TextEntry::make('participantScholarship.scholarship.tahun')
                            ->label('Tahun')
                            ->badge(),

                        Infolists\Components\TextEntry::make('is_complete')
                            ->label('Status Kelengkapan')
                            ->badge()
                            ->getStateUsing(fn($record) => $record->is_complete ? 'Lengkap' : 'Belum Lengkap')
                            ->color(fn($record) => $record->is_complete ? 'success' : 'warning'),

                        Infolists\Components\TextEntry::make('submitted_at')
                            ->label('Disubmit Pada')
                            ->dateTime('d F Y, H:i')
                            ->placeholder('-'),
                    ])
                    ->columns(2)
                    ->icon('heroicon-o-academic-cap'),

                Infolists\Components\Section::make('A. KRITERIA AKADEMIK (Core Factor - 25%)')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('ipk')
                                    ->label('IPK (12%)')
                                    ->badge()
                                    ->color('success'),

                                Infolists\Components\TextEntry::make('nilai_c1')
                                    ->label('Nilai Konversi')
                                    ->badge()
                                    ->color('primary')
                                    ->suffix('/5'),
                            ]),

                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('semester_aktif')
                                    ->label('Semester Aktif (7%)')
                                    ->badge()
                                    ->formatStateUsing(fn($state) => 'Semester ' . $state),

                                Infolists\Components\TextEntry::make('nilai_c2')
                                    ->label('Nilai Konversi')
                                    ->badge()
                                    ->color('primary')
                                    ->suffix('/5'),
                            ]),

                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('prestasi_akademik')
                                    ->label('Prestasi Akademik (6%)')
                                    ->badge()
                                    ->formatStateUsing(function ($state) {
                                        $labels = [
                                            5 => 'Juara Nasional/Internasional',
                                            4 => 'Juara Regional/Provinsi',
                                            3 => 'Juara Lokal/Kampus',
                                            2 => 'Peserta lomba',
                                            1 => 'Tidak ada',
                                        ];
                                        return $labels[$state] ?? '-';
                                    }),

                                Infolists\Components\TextEntry::make('nilai_c3')
                                    ->label('Nilai Konversi')
                                    ->badge()
                                    ->color('primary')
                                    ->suffix('/5'),
                            ]),
                    ])
                    ->icon('heroicon-o-academic-cap')
                    ->collapsible(),

                Infolists\Components\Section::make('B. KRITERIA EKONOMI (Core Factor - 35%)')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('penghasilan_orangtua')
                                    ->label('Penghasilan Orangtua (12%)')
                                    ->money('IDR')
                                    ->badge()
                                    ->color('success'),

                                Infolists\Components\TextEntry::make('nilai_c4')
                                    ->label('Nilai Konversi')
                                    ->badge()
                                    ->color('primary')
                                    ->suffix('/5'),
                            ]),

                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('jumlah_tanggungan')
                                    ->label('Jumlah Tanggungan (8%)')
                                    ->suffix(' orang')
                                    ->badge(),

                                Infolists\Components\TextEntry::make('nilai_c5')
                                    ->label('Nilai Konversi')
                                    ->badge()
                                    ->color('primary')
                                    ->suffix('/5'),
                            ]),

                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('status_rumah')
                                    ->label('Status Rumah (5%)')
                                    ->badge()
                                    ->formatStateUsing(function ($state) {
                                        $labels = [
                                            5 => 'Menumpang',
                                            4 => 'Sewa/Kontrak',
                                            3 => 'Milik (Kredit)',
                                            2 => 'Milik (Lunas Sederhana)',
                                            1 => 'Milik (Lunas Baik)',
                                        ];
                                        return $labels[$state] ?? '-';
                                    }),

                                Infolists\Components\TextEntry::make('nilai_c6')
                                    ->label('Nilai Konversi')
                                    ->badge()
                                    ->color('primary')
                                    ->suffix('/5'),
                            ]),

                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('pekerjaan_orangtua')
                                    ->label('Pekerjaan Orangtua (5%)')
                                    ->badge()
                                    ->formatStateUsing(function ($state) {
                                        $labels = [
                                            5 => 'Buruh/Tidak Bekerja',
                                            4 => 'Petani/Nelayan',
                                            3 => 'Wiraswasta',
                                            2 => 'Pegawai Swasta',
                                            1 => 'PNS/TNI/POLRI',
                                        ];
                                        return $labels[$state] ?? '-';
                                    }),

                                Infolists\Components\TextEntry::make('nilai_c7')
                                    ->label('Nilai Konversi')
                                    ->badge()
                                    ->color('primary')
                                    ->suffix('/5'),
                            ]),

                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('kepemilikan_aset')
                                    ->label('Kepemilikan Aset (5%)')
                                    ->badge()
                                    ->formatStateUsing(function ($state) {
                                        $labels = [
                                            5 => 'Tidak ada aset',
                                            4 => '1 aset minimal',
                                            3 => '2 aset',
                                            2 => '3+ aset',
                                            1 => 'Banyak aset',
                                        ];
                                        return $labels[$state] ?? '-';
                                    }),

                                Infolists\Components\TextEntry::make('nilai_c8')
                                    ->label('Nilai Konversi')
                                    ->badge()
                                    ->color('primary')
                                    ->suffix('/5'),
                            ]),
                    ])
                    ->icon('heroicon-o-banknotes')
                    ->collapsible(),

                Infolists\Components\Section::make('C. AKTIVITAS & KONTRIBUSI (Secondary Factor - 22%)')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('keaktifan_organisasi')
                                    ->label('Keaktifan Organisasi (8%)')
                                    ->badge()
                                    ->formatStateUsing(function ($state) {
                                        $labels = [
                                            5 => 'Ketua Universitas',
                                            4 => 'Pengurus Inti Universitas',
                                            3 => 'Koordinator/Ketua Fakultas',
                                            2 => 'Anggota Aktif',
                                            1 => 'Tidak Aktif',
                                        ];
                                        return $labels[$state] ?? '-';
                                    }),

                                Infolists\Components\TextEntry::make('nilai_s1')
                                    ->label('Nilai Konversi')
                                    ->badge()
                                    ->color('primary')
                                    ->suffix('/5'),
                            ]),

                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('keikutsertaan_event')
                                    ->label('Keikutsertaan Event (6%)')
                                    ->suffix(' event/semester')
                                    ->badge(),

                                Infolists\Components\TextEntry::make('nilai_s2')
                                    ->label('Nilai Konversi')
                                    ->badge()
                                    ->color('primary')
                                    ->suffix('/5'),
                            ]),

                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('prestasi_non_akademik')
                                    ->label('Prestasi Non-Akademik (5%)')
                                    ->badge()
                                    ->formatStateUsing(function ($state) {
                                        $labels = [
                                            5 => 'Juara Nasional/Internasional',
                                            4 => 'Juara Regional/Provinsi',
                                            3 => 'Juara Lokal/Kampus',
                                            2 => 'Peserta',
                                            1 => 'Tidak ada',
                                        ];
                                        return $labels[$state] ?? '-';
                                    }),

                                Infolists\Components\TextEntry::make('nilai_s3')
                                    ->label('Nilai Konversi')
                                    ->badge()
                                    ->color('primary')
                                    ->suffix('/5'),
                            ]),

                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('kontribusi_sosial')
                                    ->label('Kontribusi Sosial (3%)')
                                    ->badge()
                                    ->formatStateUsing(function ($state) {
                                        $labels = [
                                            5 => 'Aktif reguler (>10/tahun)',
                                            4 => 'Sering (5-10/tahun)',
                                            3 => 'Pernah (1-4/tahun)',
                                            2 => 'Donatur/Supporter',
                                            1 => 'Tidak ada',
                                        ];
                                        return $labels[$state] ?? '-';
                                    }),

                                Infolists\Components\TextEntry::make('nilai_s4')
                                    ->label('Nilai Konversi')
                                    ->badge()
                                    ->color('primary')
                                    ->suffix('/5'),
                            ]),
                    ])
                    ->icon('heroicon-o-user-group')
                    ->collapsible(),

                Infolists\Components\Section::make('D. PENDUKUNG (Secondary Factor - 18%)')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('riwayat_beasiswa')
                                    ->label('Riwayat Beasiswa (6%)')
                                    ->badge()
                                    ->formatStateUsing(function ($state) {
                                        $labels = [
                                            5 => 'Belum pernah',
                                            4 => 'Pernah 1x (IPK naik)',
                                            3 => 'Pernah 1x (IPK stabil)',
                                            2 => 'Pernah 2x/IPK turun',
                                            1 => 'Sering (>2x)',
                                        ];
                                        return $labels[$state] ?? '-';
                                    }),

                                Infolists\Components\TextEntry::make('nilai_s5')
                                    ->label('Nilai Konversi')
                                    ->badge()
                                    ->color('primary')
                                    ->suffix('/5'),
                            ]),

                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('kelengkapan_dokumen')
                                    ->label('Kelengkapan Dokumen (6%)')
                                    ->suffix(' dari 15 dokumen')
                                    ->badge()
                                    ->color('success'),

                                Infolists\Components\TextEntry::make('nilai_s6')
                                    ->label('Nilai Konversi')
                                    ->badge()
                                    ->color('primary')
                                    ->suffix('/5'),
                            ]),

                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('jarak_tempat_tinggal')
                                    ->label('Jarak Tempat Tinggal (6%)')
                                    ->suffix(' KM')
                                    ->badge(),

                                Infolists\Components\TextEntry::make('nilai_s7')
                                    ->label('Nilai Konversi')
                                    ->badge()
                                    ->color('primary')
                                    ->suffix('/5'),
                            ]),
                    ])
                    ->icon('heroicon-o-document-text')
                    ->collapsible(),

                Infolists\Components\Section::make('Ringkasan Nilai Konversi')
                    ->schema([
                        Infolists\Components\Grid::make(4)
                            ->schema([
                                Infolists\Components\TextEntry::make('core_factor_score')
                                    ->label('Core Factor (60%)')
                                    ->getStateUsing(function ($record) {
                                        $totalCore = (
                                            ($record->nilai_c1 * 12) +
                                            ($record->nilai_c2 * 7) +
                                            ($record->nilai_c3 * 6) +
                                            ($record->nilai_c4 * 12) +
                                            ($record->nilai_c5 * 8) +
                                            ($record->nilai_c6 * 5) +
                                            ($record->nilai_c7 * 5) +
                                            ($record->nilai_c8 * 5)
                                        ) / 60;
                                        return number_format($totalCore, 2);
                                    })
                                    ->badge()
                                    ->color('success')
                                    ->size('lg'),

                                Infolists\Components\TextEntry::make('secondary_factor_score')
                                    ->label('Secondary Factor (40%)')
                                    ->getStateUsing(function ($record) {
                                        $totalSecondary = (
                                            ($record->nilai_s1 * 8) +
                                            ($record->nilai_s2 * 6) +
                                            ($record->nilai_s3 * 5) +
                                            ($record->nilai_s4 * 3) +
                                            ($record->nilai_s5 * 6) +
                                            ($record->nilai_s6 * 6) +
                                            ($record->nilai_s7 * 6)
                                        ) / 40;
                                        return number_format($totalSecondary, 2);
                                    })
                                    ->badge()
                                    ->color('info')
                                    ->size('lg'),

                                Infolists\Components\TextEntry::make('final_score')
                                    ->label('Nilai Total Akhir')
                                    ->getStateUsing(function ($record) {
                                        $ncf = (
                                            ($record->nilai_c1 * 12) +
                                            ($record->nilai_c2 * 7) +
                                            ($record->nilai_c3 * 6) +
                                            ($record->nilai_c4 * 12) +
                                            ($record->nilai_c5 * 8) +
                                            ($record->nilai_c6 * 5) +
                                            ($record->nilai_c7 * 5) +
                                            ($record->nilai_c8 * 5)
                                        ) / 60;

                                        $nsf = (
                                            ($record->nilai_s1 * 8) +
                                            ($record->nilai_s2 * 6) +
                                            ($record->nilai_s3 * 5) +
                                            ($record->nilai_s4 * 3) +
                                            ($record->nilai_s5 * 6) +
                                            ($record->nilai_s6 * 6) +
                                            ($record->nilai_s7 * 6)
                                        ) / 40;

                                        $total = (0.6 * $ncf) + (0.4 * $nsf);
                                        return number_format($total, 2);
                                    })
                                    ->badge()
                                    ->color('primary')
                                    ->size('xl')
                                    ->weight('bold'),
                            ]),
                    ])
                    ->icon('heroicon-o-calculator')
                    ->iconColor('primary'),
            ]);
    }
}
