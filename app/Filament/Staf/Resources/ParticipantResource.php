<?php

namespace App\Filament\Staf\Resources;

use App\Filament\Staf\Resources\ParticipantResource\Pages;
use App\Models\Participant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class ParticipantResource extends Resource
{
    protected static ?string $model = Participant::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Verifikasi Peserta';

    protected static ?string $modelLabel = 'Peserta';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Peserta')
                    ->schema([
                        Forms\Components\TextInput::make('nim')
                            ->label('NIM')
                            ->required()
                            ->disabled()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('nama_lengkap')
                            ->label('Nama Lengkap')
                            ->required()
                            ->disabled()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('prodi')
                            ->label('Program Studi')
                            ->required()
                            ->disabled()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('angkatan')
                            ->label('Angkatan')
                            ->required()
                            ->disabled()
                            ->numeric(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Data Kriteria')
                    ->schema([
                        Forms\Components\TextInput::make('ipk')
                            ->label('IPK')
                            ->required()
                            ->disabled()
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(4),

                        Forms\Components\TextInput::make('penghasilan_orangtua')
                            ->label('Penghasilan Orang Tua')
                            ->required()
                            ->disabled()
                            ->numeric()
                            ->prefix('Rp'),

                        Forms\Components\TextInput::make('jumlah_tanggungan')
                            ->label('Jumlah Tanggungan')
                            ->required()
                            ->disabled()
                            ->numeric(),

                        Forms\Components\TextInput::make('prestasi')
                            ->label('Prestasi')
                            ->required()
                            ->disabled()
                            ->maxLength(20),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Status Verifikasi')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending',
                                'verified' => 'Verified',
                                'rejected' => 'Rejected',
                            ])
                            ->required()
                            ->native(false)
                            ->live(),

                        Forms\Components\Placeholder::make('verified_info')
                            ->label('Info Verifikasi')
                            ->content(
                                fn($record) => $record && $record->verified_at
                                    ? 'Diverifikasi oleh ' . ($record->verifier?->name ?? 'Unknown') . ' pada ' . $record->verified_at->format('d M Y H:i')
                                    : 'Belum diverifikasi'
                            )
                            ->visible(fn($record) => $record && $record->verified_at),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nim')
                    ->label('NIM')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('prodi')
                    ->label('Prodi')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('angkatan')
                    ->label('Angkatan')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('ipk')
                    ->label('IPK')
                    ->sortable()
                    ->badge()
                    ->color(function ($record) {
                        try {
                            $data = DB::table('participant_criteria_scores')
                                ->join('participant_scholarships', 'participant_criteria_scores.participant_scholarship_id', '=', 'participant_scholarships.id')
                                ->where('participant_scholarships.participant_id', $record->id)
                                ->select('participant_criteria_scores.ipk')
                                ->first();
                            $ipk = $data->ipk ?? 0;
                            return (float)$ipk >= 3.5 ? 'success' : 'warning';
                        } catch (\Exception $e) {
                            return 'gray';
                        }
                    })
                    ->formatStateUsing(function ($record) {
                        try {
                            $data = DB::table('participant_criteria_scores')
                                ->join('participant_scholarships', 'participant_criteria_scores.participant_scholarship_id', '=', 'participant_scholarships.id')
                                ->where('participant_scholarships.participant_id', $record->id)
                                ->select('participant_criteria_scores.ipk')
                                ->first();
                            return $data ? number_format((float)$data->ipk, 2) : '0.00';
                        } catch (\Exception $e) {
                            return '0.00';
                        }
                    }),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'verified',
                        'danger' => 'rejected',
                    ])
                    ->icons([
                        'heroicon-o-clock' => 'pending',
                        'heroicon-o-check-circle' => 'verified',
                        'heroicon-o-x-circle' => 'rejected',
                    ])
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending' => 'Pending',
                        'verified' => 'Verified',
                        'rejected' => 'Rejected',
                        default => $state,
                    }),

                Tables\Columns\IconColumn::make('is_complete')
                    ->label('Data Lengkap')
                    ->boolean()
                    ->getStateUsing(fn(Participant $record): bool => $record->isComplete())
                    ->tooltip(
                        fn(Participant $record): string =>
                        $record->isComplete() ? 'Data lengkap' : 'Data belum lengkap'
                    ),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Daftar')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'verified' => 'Verified',
                        'rejected' => 'Rejected',
                    ])
                    ->native(false),

                Tables\Filters\Filter::make('data_lengkap')
                    ->label('Data Lengkap')
                    ->query(
                        fn(Builder $query): Builder => $query->whereNotNull('penghasilan_orangtua')
                            ->whereNotNull('jumlah_tanggungan')
                            ->whereNotNull('prestasi')
                    ),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn(Participant $record) => $record->status === 'pending')
                    ->mutateFormDataUsing(function (array $data, Participant $record): array {
                        if ($data['status'] !== 'pending' && !$record->verified_at) {
                            $data['verified_at'] = now();
                            $data['verified_by'] = Auth::id();
                        }
                        return $data;
                    })
                    ->after(function (Participant $record) {
                        Notification::make()
                            ->success()
                            ->title('Status peserta berhasil diupdate')
                            ->body("Peserta {$record->nama_lengkap} telah di-{$record->status}.")
                            ->send();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkAction::make('verify')
                    ->label('Verifikasi Terpilih')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function ($records) {
                        $count = 0;
                        foreach ($records as $record) {
                            if ($record->status === 'pending') {
                                $record->update([
                                    'status' => 'verified',
                                    'verified_at' => now(),
                                    'verified_by' => Auth::id(),
                                ]);
                                $count++;
                            }
                        }

                        Notification::make()
                            ->success()
                            ->title('Verifikasi berhasil')
                            ->body("{$count} peserta berhasil diverifikasi.")
                            ->send();
                    }),

                Tables\Actions\BulkAction::make('reject')
                    ->label('Tolak Terpilih')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function ($records) {
                        $count = 0;
                        foreach ($records as $record) {
                            if ($record->status === 'pending') {
                                $record->update([
                                    'status' => 'rejected',
                                    'verified_at' => now(),
                                    'verified_by' => Auth::id(),
                                ]);
                                $count++;
                            }
                        }

                        Notification::make()
                            ->success()
                            ->title('Penolakan berhasil')
                            ->body("{$count} peserta berhasil ditolak.")
                            ->send();
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListParticipants::route('/'),
            'view' => Pages\ViewParticipant::route('/{record}'),
            'edit' => Pages\EditParticipant::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'pending')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
