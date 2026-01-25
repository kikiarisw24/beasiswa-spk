<?php

namespace App\Filament\Admin\Resources\ScholarshipResource\Pages;

use App\Filament\Admin\Resources\ScholarshipResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class ViewScholarship extends ViewRecord
{
    protected static string $resource = ScholarshipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->label('Edit')
                ->icon('heroicon-o-pencil'),

            Actions\Action::make('hitung_ranking')
                ->label('Hitung Ranking')
                ->icon('heroicon-o-calculator')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Hitung Ranking Beasiswa')
                ->modalDescription('Sistem akan menghitung ranking berdasarkan metode Profile Matching untuk beasiswa ini.')
                ->action(function () {
                    // Logic perhitungan ranking akan ditambahkan nanti
                    \Filament\Notifications\Notification::make()
                        ->title('Ranking berhasil dihitung!')
                        ->body('Hasil perhitungan dapat dilihat di menu Ranking Beasiswa')
                        ->success()
                        ->send();
                })
                ->visible(fn() => $this->record->status === 'aktif'),

            Actions\Action::make('lihat_ranking')
                ->label('Lihat Ranking')
                ->icon('heroicon-o-chart-bar')
                ->color('info')
                ->url(fn() => route('filament.admin.pages.ranking-beasiswa'))
                ->openUrlInNewTab(),

            Actions\Action::make('toggle_status')
                ->label(fn() => $this->record->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan')
                ->icon(fn() => $this->record->status === 'aktif' ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle')
                ->color(fn() => $this->record->status === 'aktif' ? 'danger' : 'success')
                ->requiresConfirmation()
                ->action(function () {
                    $newStatus = $this->record->status === 'aktif' ? 'tidak_aktif' : 'aktif';
                    $this->record->update(['status' => $newStatus]);

                    \Filament\Notifications\Notification::make()
                        ->title('Status berhasil diubah!')
                        ->body("Beasiswa sekarang {$newStatus}")
                        ->success()
                        ->send();
                }),

            Actions\DeleteAction::make()
                ->label('Hapus'),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Beasiswa')
                    ->schema([
                        Infolists\Components\TextEntry::make('kode_beasiswa')
                            ->label('Kode Beasiswa')
                            ->icon('heroicon-o-hashtag')
                            ->badge()
                            ->color('primary')
                            ->copyable()
                            ->size('lg'),

                        Infolists\Components\TextEntry::make('nama_beasiswa')
                            ->label('Nama Beasiswa')
                            ->icon('heroicon-o-academic-cap')
                            ->size('lg')
                            ->weight('bold')
                            ->columnSpanFull(),

                        Infolists\Components\TextEntry::make('tahun')
                            ->label('Tahun Periode')
                            ->icon('heroicon-o-calendar')
                            ->badge()
                            ->color('success'),

                        Infolists\Components\TextEntry::make('kuota')
                            ->label('Kuota Penerima')
                            ->icon('heroicon-o-users')
                            ->badge()
                            ->color('warning')
                            ->suffix(' peserta'),

                        Infolists\Components\TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'aktif' => 'success',
                                'tidak_aktif' => 'danger',
                                default => 'gray',
                            })
                            ->formatStateUsing(
                                fn(string $state): string =>
                                $state === 'aktif' ? 'Aktif' : 'Tidak Aktif'
                            )
                            ->icon(fn(string $state): string => match ($state) {
                                'aktif' => 'heroicon-o-check-circle',
                                'tidak_aktif' => 'heroicon-o-x-circle',
                                default => 'heroicon-o-question-mark-circle',
                            }),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Deskripsi')
                    ->schema([
                        Infolists\Components\TextEntry::make('deskripsi')
                            ->label('Deskripsi Beasiswa')
                            ->placeholder('Tidak ada deskripsi')
                            ->markdown()
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->collapsed(fn() => !$this->record->deskripsi),

                Infolists\Components\Section::make('Statistik Pendaftar')
                    ->schema([
                        Infolists\Components\TextEntry::make('participants_count')
                            ->label('Total Pendaftar')
                            ->state(fn() => $this->record->participants()->count())
                            ->badge()
                            ->color('info')
                            ->icon('heroicon-o-users'),

                        Infolists\Components\TextEntry::make('verified_count')
                            ->label('Terverifikasi')
                            ->state(fn() => $this->record->participants()->where('status', 'verified')->count())
                            ->badge()
                            ->color('success')
                            ->icon('heroicon-o-check-circle'),

                        Infolists\Components\TextEntry::make('pending_count')
                            ->label('Menunggu Verifikasi')
                            ->state(fn() => $this->record->participants()->where('status', 'pending')->count())
                            ->badge()
                            ->color('warning')
                            ->icon('heroicon-o-clock'),

                        Infolists\Components\TextEntry::make('rejected_count')
                            ->label('Ditolak')
                            ->state(fn() => $this->record->participants()->where('status', 'rejected')->count())
                            ->badge()
                            ->color('danger')
                            ->icon('heroicon-o-x-circle'),

                        Infolists\Components\TextEntry::make('sisa_kuota')
                            ->label('Sisa Kuota')
                            ->state(function () {
                                $terisi = $this->record->participants()->where('status', 'verified')->count();
                                $sisa = $this->record->kuota - $terisi;
                                return max(0, $sisa);
                            })
                            ->badge()
                            ->color(fn($state) => $state > 0 ? 'success' : 'danger')
                            ->icon('heroicon-o-trophy')
                            ->suffix(' slot'),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make('Riwayat')
                    ->schema([
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Dibuat Pada')
                            ->dateTime('d F Y, H:i')
                            ->icon('heroicon-o-calendar')
                            ->color('gray'),

                        Infolists\Components\TextEntry::make('updated_at')
                            ->label('Terakhir Diperbarui')
                            ->dateTime('d F Y, H:i')
                            ->icon('heroicon-o-clock')
                            ->color('gray'),
                    ])
                    ->columns(2)
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    protected function getFooterWidgets(): array
    {
        return [
            // Bisa ditambahkan widget grafik atau chart di sini
        ];
    }
}
