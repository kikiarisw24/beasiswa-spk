<?php

namespace App\Filament\Mahasiswa\Widgets;

use App\Models\Scholarship;
use App\Models\ParticipantScholarship;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;
use Filament\Notifications\Notification;

class BeasiswaWidget extends BaseWidget
{
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = '🎓 Program Beasiswa Tersedia';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Scholarship::query()
                    ->where(function ($query) {
                        $query->where('status', 'active')
                            ->orWhere('status', 1);
                    })
                    ->latest()
            )
            ->columns([
                Tables\Columns\TextColumn::make('kode_beasiswa')
                    ->label('Kode')
                    ->badge()
                    ->color('primary')
                    ->searchable(),

                Tables\Columns\TextColumn::make('nama_beasiswa')
                    ->label('Nama Beasiswa')
                    ->searchable()
                    ->weight('bold')
                    ->wrap(),

                Tables\Columns\TextColumn::make('tahun')
                    ->label('Tahun')
                    ->badge()
                    ->color('info')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('kuota')
                    ->label('Kuota')
                    ->badge()
                    ->color('success')
                    ->formatStateUsing(fn($state) => $state . ' orang')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('status_pendaftaran')
                    ->label('Status')
                    ->getStateUsing(function (Scholarship $record) {
                        $participant = Auth::user()->participant;

                        if (!$participant) {
                            return 'Belum Lengkap Data';
                        }

                        $exists = ParticipantScholarship::where('participant_id', $participant->id)
                            ->where('scholarship_id', $record->id)
                            ->exists();

                        return $exists ? 'Sudah Terdaftar' : 'Belum Terdaftar';
                    })
                    ->colors([
                        'success' => 'Sudah Terdaftar',
                        'warning' => 'Belum Terdaftar',
                        'danger' => 'Belum Lengkap Data',
                    ])
                    ->icons([
                        'heroicon-o-check-circle' => 'Sudah Terdaftar',
                        'heroicon-o-clock' => 'Belum Terdaftar',
                        'heroicon-o-exclamation-triangle' => 'Belum Lengkap Data',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('daftar')
                    ->label('Daftar')
                    ->icon('heroicon-o-pencil-square')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Daftar Beasiswa')
                    ->modalDescription(
                        fn(Scholarship $record) =>
                        'Anda akan mendaftar pada program beasiswa: ' . $record->nama_beasiswa
                    )
                    ->modalSubmitActionLabel('Ya, Daftar')
                    ->action(function (Scholarship $record) {
                        $participant = Auth::user()->participant;

                        if (!$participant) {
                            Notification::make()
                                ->title('Gagal')
                                ->body('Anda harus melengkapi data diri terlebih dahulu.')
                                ->danger()
                                ->send();
                            return;
                        }

                        if (!$participant->isComplete()) {
                            Notification::make()
                                ->title('Gagal')
                                ->body('Data diri Anda belum lengkap. Silakan lengkapi terlebih dahulu.')
                                ->warning()
                                ->send();
                            return;
                        }

                        // Cek apakah sudah terdaftar
                        $exists = ParticipantScholarship::where('participant_id', $participant->id)
                            ->where('scholarship_id', $record->id)
                            ->exists();

                        if ($exists) {
                            Notification::make()
                                ->title('Info')
                                ->body('Anda sudah terdaftar pada beasiswa ini.')
                                ->info()
                                ->send();
                            return;
                        }

                        // Daftar beasiswa
                        ParticipantScholarship::create([
                            'participant_id' => $participant->id,
                            'scholarship_id' => $record->id,
                        ]);

                        Notification::make()
                            ->title('Berhasil')
                            ->body('Anda berhasil mendaftar pada beasiswa: ' . $record->nama_beasiswa)
                            ->success()
                            ->send();
                    })
                    ->visible(function (Scholarship $record) {
                        $participant = Auth::user()->participant;

                        if (!$participant || !$participant->isComplete()) {
                            return false;
                        }

                        $exists = ParticipantScholarship::where('participant_id', $participant->id)
                            ->where('scholarship_id', $record->id)
                            ->exists();

                        return !$exists;
                    }),

                Tables\Actions\Action::make('sudah_terdaftar')
                    ->label('Sudah Terdaftar')
                    ->icon('heroicon-o-check-circle')
                    ->color('gray')
                    ->disabled()
                    ->visible(function (Scholarship $record) {
                        $participant = Auth::user()->participant;

                        if (!$participant) {
                            return false;
                        }

                        return ParticipantScholarship::where('participant_id', $participant->id)
                            ->where('scholarship_id', $record->id)
                            ->exists();
                    }),
            ])
            ->emptyStateHeading('Tidak Ada Beasiswa Tersedia')
            ->emptyStateDescription('Belum ada program beasiswa yang dibuka saat ini.')
            ->emptyStateIcon('heroicon-o-academic-cap')
            ->striped();
    }
}
