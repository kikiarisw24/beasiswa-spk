<?php

namespace App\Filament\Admin\Resources\ParticipantResource\Pages;

use App\Filament\Admin\Resources\ParticipantResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ViewParticipant extends ViewRecord
{
    protected static string $resource = ParticipantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->label('Edit')
                ->icon('heroicon-o-pencil'),

            Actions\Action::make('verify')
                ->label('Verifikasi')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Verifikasi Peserta')
                ->modalDescription('Apakah Anda yakin data peserta ini sudah benar dan ingin diverifikasi?')
                ->action(function () {
                    $this->record->update([
                        'status' => 'verified',
                        'verified_at' => now(),
                        'verified_by' => Auth::id(),
                    ]);
                    \Filament\Notifications\Notification::make()
                        ->title('Peserta berhasil diverifikasi')
                        ->success()
                        ->send();
                })
                ->visible(fn() => $this->record->status === 'pending'),

            Actions\Action::make('reject')
                ->label('Tolak')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Tolak Peserta')
                ->modalDescription('Apakah Anda yakin ingin menolak peserta ini?')
                ->action(function () {
                    $this->record->update(['status' => 'rejected']);
                    \Filament\Notifications\Notification::make()
                        ->title('Peserta ditolak')
                        ->danger()
                        ->send();
                })
                ->visible(fn() => $this->record->status === 'pending'),

            Actions\DeleteAction::make()
                ->label('Hapus'),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Peserta')
                    ->schema([
                        Infolists\Components\TextEntry::make('nama_lengkap')
                            ->label('Nama Lengkap')
                            ->icon('heroicon-o-user')
                            ->size('lg')
                            ->weight('bold'),

                        Infolists\Components\TextEntry::make('user.email')
                            ->label('Email')
                            ->icon('heroicon-o-envelope')
                            ->copyable(),

                        Infolists\Components\TextEntry::make('nim')
                            ->label('NIM')
                            ->icon('heroicon-o-identification')
                            ->copyable(),

                        Infolists\Components\TextEntry::make('scholarship.nama_beasiswa')
                            ->label('Beasiswa')
                            ->badge()
                            ->color('primary')
                            ->default('-')
                            ->visible(fn($record) => $record->scholarship_id ?? false),

                        Infolists\Components\TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'pending' => 'warning',
                                'verified' => 'success',
                                'rejected' => 'danger',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                'pending' => 'Menunggu Verifikasi',
                                'verified' => 'Terverifikasi',
                                'rejected' => 'Ditolak',
                                default => $state,
                            })
                            ->icon(fn(string $state): string => match ($state) {
                                'pending' => 'heroicon-o-clock',
                                'verified' => 'heroicon-o-check-circle',
                                'rejected' => 'heroicon-o-x-circle',
                                default => 'heroicon-o-question-mark-circle',
                            }),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Data Akademik')
                    ->schema([
                        Infolists\Components\TextEntry::make('nim')
                            ->label('IPK')
                            ->badge()
                            ->color('warning')
                            ->formatStateUsing(function ($state, $record) {
                                try {
                                    $data = DB::table('participant_criteria_scores')
                                        ->join('participant_scholarships', 'participant_criteria_scores.participant_scholarship_id', '=', 'participant_scholarships.id')
                                        ->where('participant_scholarships.participant_id', $record->id)
                                        ->select('participant_criteria_scores.ipk')
                                        ->first();

                                    if ($data && $data->ipk) {
                                        return number_format((float)$data->ipk, 2);
                                    }
                                    return '0.00';
                                } catch (\Exception $e) {
                                    return 'Error';
                                }
                            }),

                        Infolists\Components\TextEntry::make('prodi')
                            ->label('Program Studi')
                            ->icon('heroicon-o-academic-cap')
                            ->columnSpanFull(),

                        Infolists\Components\TextEntry::make('angkatan')
                            ->label('Angkatan')
                            ->badge()
                            ->color('info'),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make('Data Keluarga')
                    ->schema([
                        Infolists\Components\TextEntry::make('nim')
                            ->label('Penghasilan Orang Tua')
                            ->icon('heroicon-o-banknotes')
                            ->formatStateUsing(function ($state, $record) {
                                try {
                                    $data = DB::table('participant_criteria_scores')
                                        ->join('participant_scholarships', 'participant_criteria_scores.participant_scholarship_id', '=', 'participant_scholarships.id')
                                        ->where('participant_scholarships.participant_id', $record->id)
                                        ->select('participant_criteria_scores.penghasilan_orangtua')
                                        ->first();

                                    if ($data && $data->penghasilan_orangtua) {
                                        return 'Rp ' . number_format($data->penghasilan_orangtua, 0, ',', '.');
                                    }
                                    return '-';
                                } catch (\Exception $e) {
                                    return 'Error';
                                }
                            }),

                        Infolists\Components\TextEntry::make('nim')
                            ->label('Jumlah Tanggungan')
                            ->suffix(' orang')
                            ->icon('heroicon-o-users')
                            ->badge()
                            ->color('warning')
                            ->formatStateUsing(function ($state, $record) {
                                try {
                                    $data = DB::table('participant_criteria_scores')
                                        ->join('participant_scholarships', 'participant_criteria_scores.participant_scholarship_id', '=', 'participant_scholarships.id')
                                        ->where('participant_scholarships.participant_id', $record->id)
                                        ->select('participant_criteria_scores.jumlah_tanggungan')
                                        ->first();

                                    if ($data && $data->jumlah_tanggungan) {
                                        return $data->jumlah_tanggungan;
                                    }
                                    return '-';
                                } catch (\Exception $e) {
                                    return 'Error';
                                }
                            }),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Infolists\Components\Section::make('Prestasi')
                    ->schema([
                        Infolists\Components\TextEntry::make('nim')
                            ->label('Prestasi Akademik')
                            ->icon('heroicon-o-trophy')
                            ->badge()
                            ->color('info')
                            ->formatStateUsing(function ($state, $record) {
                                try {
                                    $data = DB::table('participant_criteria_scores')
                                        ->join('participant_scholarships', 'participant_criteria_scores.participant_scholarship_id', '=', 'participant_scholarships.id')
                                        ->where('participant_scholarships.participant_id', $record->id)
                                        ->select('participant_criteria_scores.prestasi_akademik')
                                        ->first();

                                    if ($data && $data->prestasi_akademik) {
                                        return match ((int)$data->prestasi_akademik) {
                                            5 => 'Internasional',
                                            4 => 'Nasional',
                                            3 => 'Provinsi',
                                            2 => 'Kabupaten',
                                            1 => 'Tidak Ada',
                                            default => 'Belum diisi',
                                        };
                                    }
                                    return 'Belum diisi';
                                } catch (\Exception $e) {
                                    return 'Error';
                                }
                            })
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('Dokumen')
                    ->schema([
                        Infolists\Components\TextEntry::make('dokumen_path')
                            ->label('File Dokumen')
                            ->formatStateUsing(fn($state) => $state ? basename($state) : 'Belum upload')
                            ->badge()
                            ->color(fn($state) => $state ? 'success' : 'danger')
                            ->icon(fn($state) => $state ? 'heroicon-o-document-check' : 'heroicon-o-document-x')
                            ->url(fn($record) => $record->dokumen_path ? asset('storage/' . $record->dokumen_path) : null)
                            ->openUrlInNewTab(),
                    ])
                    ->collapsible()
                    ->visible(fn($record) => !empty($record->dokumen_path)),

                Infolists\Components\Section::make('Riwayat')
                    ->schema([
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Tanggal Daftar')
                            ->dateTime('d F Y, H:i')
                            ->icon('heroicon-o-calendar')
                            ->color('gray'),

                        Infolists\Components\TextEntry::make('updated_at')
                            ->label('Terakhir Diperbarui')
                            ->dateTime('d F Y, H:i')
                            ->icon('heroicon-o-clock')
                            ->color('gray'),

                        Infolists\Components\TextEntry::make('verified_at')
                            ->label('Tanggal Verifikasi')
                            ->dateTime('d F Y, H:i')
                            ->icon('heroicon-o-check-badge')
                            ->color('success')
                            ->visible(fn($record) => !empty($record->verified_at)),

                        Infolists\Components\TextEntry::make('verifier.name')
                            ->label('Diverifikasi Oleh')
                            ->icon('heroicon-o-user-circle')
                            ->badge()
                            ->color('success')
                            ->visible(fn($record) => !empty($record->verified_by)),
                    ])
                    ->columns(2)
                    ->collapsible()
                    ->collapsed(),
            ]);
    }
}
