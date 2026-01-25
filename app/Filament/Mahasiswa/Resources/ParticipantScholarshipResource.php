<?php

namespace App\Filament\Mahasiswa\Resources;

use App\Filament\Mahasiswa\Resources\ParticipantScholarshipResource\Pages;
use App\Models\Scholarship;
use App\Models\ParticipantScholarship;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;

class ParticipantScholarshipResource extends Resource
{
    protected static ?string $model = Scholarship::class; // Ubah dari ParticipantScholarship ke Scholarship

    protected static ?string $navigationLabel = 'Daftar Beasiswa';
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?int $navigationSort = 2;
    protected static ?string $pluralLabel = 'Daftar Beasiswa';
    protected static ?string $slug = 'participant-scholarships';

    public static function shouldRegisterNavigation(): bool
    {
        $user = Filament::auth()->user();

        if (! $user) {
            return false;
        }

        $user->loadMissing('participant');

        return $user->isMahasiswa();
    }

    /* =========================
     | FORM
     ========================= */
    public static function form(Form $form): Form
    {
        return $form->schema([
            // Form tidak diperlukan karena ini read-only
        ]);
    }

    /* =========================
     | TABLE - Daftar Beasiswa Tersedia
     ========================= */
    public static function table(Table $table): Table
    {
        return $table
            ->query(
                Scholarship::query()
                    ->where('status', 'active')
                    ->orWhere('status', 1)
                    ->latest()
            )
            ->columns([
                Tables\Columns\TextColumn::make('kode_beasiswa')
                    ->label('Kode')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('nama_beasiswa')
                    ->label('Nama Beasiswa')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap()
                    ->description(
                        fn(Scholarship $record): string =>
                        $record->deskripsi ? \Illuminate\Support\Str::limit($record->deskripsi, 100) : 'Tidak ada deskripsi'
                    ),

                Tables\Columns\TextColumn::make('tahun')
                    ->label('Tahun')
                    ->badge()
                    ->color('info')
                    ->alignCenter()
                    ->sortable(),

                Tables\Columns\TextColumn::make('kuota')
                    ->label('Kuota')
                    ->badge()
                    ->color('success')
                    ->formatStateUsing(fn($state) => $state . ' orang')
                    ->alignCenter()
                    ->sortable(),

                Tables\Columns\TextColumn::make('registration_status')
                    ->label('Status Pendaftaran')
                    ->getStateUsing(function (Scholarship $record) {
                        $participant = Auth::user()->participant;

                        if (!$participant) {
                            return 'Lengkapi Data Diri';
                        }

                        if (!$participant->isComplete()) {
                            return 'Data Belum Lengkap';
                        }

                        $exists = ParticipantScholarship::where('participant_id', $participant->id)
                            ->where('scholarship_id', $record->id)
                            ->exists();

                        return $exists ? 'Sudah Terdaftar' : 'Belum Terdaftar';
                    })
                    ->colors([
                        'success' => 'Sudah Terdaftar',
                        'warning' => 'Belum Terdaftar',
                        'danger' => fn($state) => in_array($state, ['Lengkapi Data Diri', 'Data Belum Lengkap']),
                    ])
                    ->icons([
                        'heroicon-o-check-circle' => 'Sudah Terdaftar',
                        'heroicon-o-clock' => 'Belum Terdaftar',
                        'heroicon-o-exclamation-triangle' => fn($state) => in_array($state, ['Lengkapi Data Diri', 'Data Belum Lengkap']),
                    ]),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tahun')
                    ->label('Tahun')
                    ->options(function () {
                        return Scholarship::where('status', 'active')
                            ->orWhere('status', 1)
                            ->distinct()
                            ->pluck('tahun', 'tahun')
                            ->toArray();
                    }),

                Tables\Filters\Filter::make('belum_terdaftar')
                    ->label('Belum Terdaftar')
                    ->query(function (Builder $query) {
                        $participant = Auth::user()->participant;

                        if (!$participant) {
                            return $query;
                        }

                        // Get scholarship IDs yang sudah didaftar
                        $registeredScholarshipIds = ParticipantScholarship::where('participant_id', $participant->id)
                            ->pluck('scholarship_id')
                            ->toArray();

                        // Filter yang belum terdaftar
                        return $query->whereNotIn('id', $registeredScholarshipIds);
                    })
                    ->toggle(),
            ])
            ->actions([
                Tables\Actions\Action::make('detail')
                    ->label('Detail')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->modalHeading(fn(Scholarship $record) => 'Detail: ' . $record->nama_beasiswa)
                    ->modalContent(fn(Scholarship $record) => view('filament.mahasiswa.modals.scholarship-detail', ['scholarship' => $record]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->slideOver(),

                Tables\Actions\Action::make('daftar')
                    ->label('Daftar')
                    ->icon('heroicon-o-pencil-square')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Pendaftaran')
                    ->modalDescription(
                        fn(Scholarship $record) =>
                        'Anda akan mendaftar pada program beasiswa: ' . $record->nama_beasiswa . '. Pastikan data diri Anda sudah lengkap dan benar.'
                    )
                    ->modalSubmitActionLabel('Ya, Daftar Sekarang')
                    ->modalIcon('heroicon-o-academic-cap')
                    ->action(function (Scholarship $record) {
                        $participant = Auth::user()->participant;

                        // Validasi 1: Cek participant ada
                        if (!$participant) {
                            Notification::make()
                                ->title('Data Diri Belum Ada')
                                ->body('Anda harus melengkapi data diri terlebih dahulu sebelum mendaftar beasiswa.')
                                ->danger()
                                ->duration(5000)
                                ->send();
                            return;
                        }

                        // Validasi 2: Cek data lengkap
                        if (!$participant->isComplete()) {
                            Notification::make()
                                ->title('Data Diri Belum Lengkap')
                                ->body('Silakan lengkapi data diri Anda terlebih dahulu.')
                                ->warning()
                                ->duration(5000)
                                ->send();
                            return;
                        }

                        // Validasi 3: Cek sudah terdaftar
                        $exists = ParticipantScholarship::where('participant_id', $participant->id)
                            ->where('scholarship_id', $record->id)
                            ->exists();

                        if ($exists) {
                            Notification::make()
                                ->title('Sudah Terdaftar')
                                ->body('Anda sudah terdaftar pada beasiswa ini.')
                                ->info()
                                ->duration(5000)
                                ->send();
                            return;
                        }

                        // Proses pendaftaran
                        try {
                            ParticipantScholarship::create([
                                'participant_id' => $participant->id,
                                'scholarship_id' => $record->id,
                            ]);

                            Notification::make()
                                ->title('Pendaftaran Berhasil!')
                                ->body('Anda berhasil mendaftar pada beasiswa: ' . $record->nama_beasiswa)
                                ->success()
                                ->duration(5000)
                                ->send();

                            // Refresh table
                            // No need to redirect, just refresh
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Pendaftaran Gagal')
                                ->body('Terjadi kesalahan: ' . $e->getMessage())
                                ->danger()
                                ->duration(5000)
                                ->send();
                        }
                    })
                    ->visible(function (Scholarship $record) {
                        $participant = Auth::user()->participant;

                        // Tidak tampil jika data belum lengkap
                        if (!$participant || !$participant->isComplete()) {
                            return false;
                        }

                        // Tidak tampil jika sudah terdaftar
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

                Tables\Actions\Action::make('lengkapi_data')
                    ->label('Lengkapi Data Diri')
                    ->icon('heroicon-o-exclamation-triangle')
                    ->color('warning')
                    ->url(route('filament.mahasiswa.resources.participants.index'))
                    ->visible(function () {
                        $participant = Auth::user()->participant;
                        return !$participant || !$participant->isComplete();
                    }),
            ])
            ->bulkActions([
                // Tidak ada bulk actions
            ])
            ->emptyStateHeading('Tidak Ada Beasiswa Tersedia')
            ->emptyStateDescription('Belum ada program beasiswa yang dibuka saat ini. Silakan cek kembali nanti.')
            ->emptyStateIcon('heroicon-o-academic-cap')
            ->striped()
            ->defaultSort('created_at', 'desc');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function canViewAny(): bool
    {
        $user = Auth::user();
        return $user && $user->isMahasiswa();
    }

    /* =========================
     | PAGES
     ========================= */
    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListParticipantScholarships::route('/'),
        ];
    }
}
