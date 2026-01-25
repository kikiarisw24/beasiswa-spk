<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ScholarshipResource\Pages;
use App\Models\Scholarship;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ScholarshipResource extends Resource
{
    protected static ?string $model = Scholarship::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Kelola Beasiswa';

    protected static ?string $modelLabel = 'Beasiswa';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationGroup = 'Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Beasiswa')
                    ->schema([
                        Forms\Components\TextInput::make('kode_beasiswa')
                            ->label('Kode Beasiswa')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(20)
                            ->placeholder('BSW-01')
                            ->helperText('Contoh: BSW-01, BSW-02, BSW-PRESTASI'),

                        Forms\Components\TextInput::make('nama_beasiswa')
                            ->label('Nama Beasiswa')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Beasiswa Prestasi Akademik')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('tahun')
                            ->label('Tahun')
                            ->required()
                            ->numeric()
                            ->default(date('Y'))
                            ->minValue(2020)
                            ->maxValue(2030)
                            ->helperText('Tahun periode beasiswa'),

                        Forms\Components\TextInput::make('kuota')
                            ->label('Kuota')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->default(10)
                            ->suffix('peserta')
                            ->helperText('Jumlah penerima beasiswa'),

                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'aktif' => 'Aktif',
                                'tidak_aktif' => 'Tidak Aktif',
                            ])
                            ->required()
                            ->native(false)
                            ->default('aktif')
                            ->helperText('Status beasiswa saat ini'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Keterangan')
                    ->schema([
                        Forms\Components\Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->rows(4)
                            ->maxLength(1000)
                            ->placeholder('Deskripsi lengkap tentang beasiswa ini...')
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode_beasiswa')
                    ->label('Kode')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary')
                    ->copyable()
                    ->copyMessage('Kode disalin!')
                    ->copyMessageDuration(1500),

                Tables\Columns\TextColumn::make('nama_beasiswa')
                    ->label('Nama Beasiswa')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap()
                    ->description(
                        fn(Scholarship $record): ?string =>
                        $record->deskripsi ? Str::limit($record->deskripsi, 60) : null
                    ),

                Tables\Columns\TextColumn::make('kuota')
                    ->label('Kuota')
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('participants_count')
                    ->label('Total Pendaftar')
                    ->counts('participants')
                    ->badge()
                    ->color('info')
                    ->alignCenter()
                    ->default('0'),

                Tables\Columns\TextColumn::make('tahun')
                    ->label('Tahun')
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'aktif',
                        'danger' => 'tidak_aktif',
                    ])
                    ->icons([
                        'heroicon-o-check-circle' => 'aktif',
                        'heroicon-o-x-circle' => 'tidak_aktif',
                    ])
                    ->formatStateUsing(
                        fn(string $state): string =>
                        $state === 'aktif' ? 'Aktif' : 'Tidak Aktif'
                    ),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'aktif' => 'Aktif',
                        'tidak_aktif' => 'Tidak Aktif',
                    ])
                    ->native(false),

                Tables\Filters\SelectFilter::make('tahun')
                    ->label('Tahun')
                    ->options(function () {
                        $years = [];
                        for ($i = date('Y'); $i >= 2020; $i--) {
                            $years[$i] = $i;
                        }
                        return $years;
                    })
                    ->native(false),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\Action::make('hitung_ranking')
                        ->label('Hitung Ranking')
                        ->icon('heroicon-o-calculator')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Hitung Ranking Beasiswa')
                        ->modalDescription('Apakah Anda yakin ingin menghitung ranking untuk beasiswa ini?')
                        ->action(function (Scholarship $record) {
                            // Logic untuk hitung ranking akan ditambahkan nanti
                            \Filament\Notifications\Notification::make()
                                ->title('Ranking dihitung!')
                                ->success()
                                ->send();
                        })
                        ->visible(fn(Scholarship $record) => $record->status === 'aktif'),

                    Tables\Actions\Action::make('lihat_ranking')
                        ->label('Lihat Ranking')
                        ->icon('heroicon-o-chart-bar')
                        ->color('info')
                        ->url(
                            fn(Scholarship $record) =>
                            route('filament.admin.pages.ranking-beasiswa')
                        ),

                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->paginated([10, 25, 50, 100]);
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
            'index' => Pages\ListScholarships::route('/'),
            'create' => Pages\CreateScholarship::route('/create'),
            'edit' => Pages\EditScholarship::route('/{record}/edit'),
            'view' => Pages\ViewScholarship::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'aktif')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }
}
