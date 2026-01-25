<?php

namespace App\Filament\Staf\Resources;

use App\Filament\Staf\Resources\ParticipantScoreResource\Pages;
use App\Models\ParticipantScore;
use App\Models\Participant;
use App\Models\Criteria;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;

class ParticipantScoreResource extends Resource
{
    protected static ?string $model = ParticipantScore::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Input Nilai Kriteria';

    protected static ?string $modelLabel = 'Nilai Peserta';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Input Nilai Kriteria')
                    ->description('Input nilai peserta untuk setiap kriteria penilaian')
                    ->schema([
                        Forms\Components\Select::make('participant_id')
                            ->label('Peserta')
                            ->options(
                                Participant::where('status', 'verified')
                                    ->orderBy('nama_lengkap')
                                    ->get()
                                    ->mapWithKeys(fn($p) => [
                                        $p->id => "{$p->nama_lengkap} ({$p->nim})"
                                    ])
                            )
                            ->required()
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                if ($state) {
                                    $participant = Participant::find($state);
                                    if ($participant) {
                                        $set('participant_info', [
                                            'nim' => $participant->nim,
                                            'prodi' => $participant->prodi,
                                            'ipk' => $participant->ipk,
                                        ]);
                                    }
                                }
                            })
                            ->disabled(fn($operation) => $operation === 'edit'),

                        Forms\Components\Placeholder::make('info')
                            ->label('Info Peserta')
                            ->content(function ($get) {
                                $participantId = $get('participant_id');
                                if (!$participantId) {
                                    return 'Pilih peserta terlebih dahulu';
                                }

                                $participant = \App\Models\Participant::find($participantId);
                                if (!$participant) {
                                    return 'Data tidak ditemukan';
                                }

                                return new \Illuminate\Support\HtmlString(
                                    '<div class="space-y-2">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="font-semibold">NIM:</span> ' . $participant->nim . '
                    </div>
                    <div>
                        <span class="font-semibold">Prodi:</span> ' . $participant->prodi . '
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-4 pt-2 border-t">
                    <div>
                        <span class="font-semibold">IPK:</span> 
                        <span class="px-2 py-1 rounded bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">' .
                                        number_format($participant->ipk, 2) .
                                        '</span>
                    </div>
                    <div>
                        <span class="font-semibold">Penghasilan:</span> 
                        <span class="px-2 py-1 rounded bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">' .
                                        'Rp ' . number_format($participant->penghasilan_orangtua, 0, ',', '.') .
                                        '</span>
                    </div>
                    <div>
                        <span class="font-semibold">Tanggungan:</span> 
                        <span class="px-2 py-1 rounded bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200">' .
                                        $participant->jumlah_tanggungan . ' orang' .
                                        '</span>
                    </div>
                </div>
                <div class="pt-2 border-t">
                    <span class="font-semibold">Prestasi:</span> 
                    <span class="px-2 py-1 rounded bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">' .
                                        ucfirst($participant->prestasi ?? '-') .
                                        '</span>
                </div>
            </div>'
                                );
                            })
                            ->columnSpanFull(),

                        Forms\Components\Select::make('criteria_id')
                            ->label('Kriteria')
                            ->required()
                            ->options(function ($get) {
                                $participantId = $get('participant_id');

                                if (!$participantId) {
                                    return [];
                                }

                                // Ambil semua kriteria
                                $allCriteria = \App\Models\Criteria::pluck('name', 'id');

                                // Ambil kriteria yang sudah diinput untuk peserta ini
                                $usedCriteriaIds = \App\Models\ParticipantScore::where('participant_id', $participantId)
                                    ->pluck('criteria_id')
                                    ->toArray();

                                // Filter: hapus kriteria yang sudah diinput
                                return $allCriteria->reject(function ($name, $id) use ($usedCriteriaIds) {
                                    return in_array($id, $usedCriteriaIds);
                                });
                            })
                            ->searchable()
                            ->native(false)
                            ->helperText('Hanya kriteria yang belum diinput yang muncul')
                            ->disabled(fn($get) => !$get('participant_id'))
                            ->placeholder('Pilih kriteria'),

                        Forms\Components\TextInput::make('value')
                            ->label('Nilai')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(5)
                            ->step(1)  // Integer saja (1, 2, 3, 4, 5)
                            ->suffix('/ 5')
                            ->helperText('Masukkan nilai antara 1 - 5 (1=Sangat Kurang, 5=Sangat Baik)')
                            ->placeholder('Contoh: 4'),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('participant.nama_lengkap')
                    ->label('Nama Peserta')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('participant.nim')
                    ->label('NIM')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('criteria.name')
                    ->label('Kriteria')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('criteria.code')
                    ->label('Kode')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('value')
                    ->label('Nilai')
                    ->numeric(2)
                    ->sortable()
                    ->badge()
                    ->color(fn($state) => $state >= 80 ? 'success' : ($state >= 60 ? 'warning' : 'danger')),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Input')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Update')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('participant_id')
                    ->label('Peserta')
                    ->options(
                        Participant::where('status', 'verified')
                            ->orderBy('nama_lengkap')
                            ->pluck('nama_lengkap', 'id')
                    )
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('criteria_id')
                    ->label('Kriteria')
                    ->options(Criteria::pluck('name', 'id'))
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Belum Ada Nilai')
            ->emptyStateDescription('Mulai input nilai untuk peserta yang sudah terverifikasi.')
            ->emptyStateIcon('heroicon-o-document-text');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListParticipantScores::route('/'),
            'create' => Pages\CreateParticipantScore::route('/create'),
            'edit' => Pages\EditParticipantScore::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $totalVerified = Participant::where('status', 'verified')->count();
        $totalCriteria = Criteria::count();
        $expectedScores = $totalVerified * $totalCriteria;
        $actualScores = static::getModel()::count();

        if ($expectedScores === 0) return null;

        $percentage = round(($actualScores / $expectedScores) * 100);
        return "{$percentage}%";
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $totalVerified = Participant::where('status', 'verified')->count();
        $totalCriteria = Criteria::count();
        $expectedScores = $totalVerified * $totalCriteria;
        $actualScores = static::getModel()::count();

        if ($expectedScores === 0) return 'gray';

        $percentage = ($actualScores / $expectedScores) * 100;

        if ($percentage >= 80) return 'success';
        if ($percentage >= 50) return 'warning';
        return 'danger';
    }
}
