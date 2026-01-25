<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ParticipantResource\Pages;
use App\Models\Participant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ParticipantResource extends Resource
{
    protected static ?string $model = Participant::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Data Peserta';

    protected static ?string $modelLabel = 'Peserta';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationGroup = 'Data';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Peserta')
                    ->description('Data peserta - Read Only untuk Admin')
                    ->schema([
                        Forms\Components\TextInput::make('nim')
                            ->label('NIM')
                            ->disabled(),

                        Forms\Components\TextInput::make('nama_lengkap')
                            ->label('Nama Lengkap')
                            ->disabled(),

                        Forms\Components\TextInput::make('prodi')
                            ->label('Program Studi')
                            ->disabled(),

                        Forms\Components\TextInput::make('angkatan')
                            ->label('Angkatan')
                            ->disabled(),

                        Forms\Components\TextInput::make('ipk')
                            ->label('IPK')
                            ->disabled(),

                        Forms\Components\TextInput::make('penghasilan_orangtua')
                            ->label('Penghasilan Orang Tua')
                            ->disabled()
                            ->prefix('Rp'),

                        Forms\Components\TextInput::make('jumlah_tanggungan')
                            ->label('Jumlah Tanggungan')
                            ->disabled(),

                        Forms\Components\TextInput::make('prestasi')
                            ->label('Prestasi')
                            ->disabled(),

                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Menunggu Verifikasi',
                                'verified' => 'Terverifikasi',
                                'rejected' => 'Ditolak',
                            ])
                            ->disabled()
                            ->native(false),
                    ])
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
                    ->label('Nama')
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
                    ->color(fn($record) => (float)$record->getRawOriginal('ipk') >= 3.5 ? 'success' : 'warning')
                    ->formatStateUsing(fn($record) => number_format((float)$record->getRawOriginal('ipk'), 2)),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'verified' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => ucfirst($state)),

                Tables\Columns\IconColumn::make('is_complete')
                    ->label('Data Lengkap')
                    ->boolean()
                    ->getStateUsing(fn(Participant $record): bool => $record->isComplete())
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Daftar')
                    ->dateTime('d M Y')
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

                Tables\Filters\SelectFilter::make('prodi')
                    ->label('Program Studi')
                    ->options(fn() => Participant::distinct()->pluck('prodi', 'prodi'))
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                // No bulk actions for read-only resource
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Belum Ada Peserta')
            ->emptyStateDescription('Data peserta akan muncul setelah mahasiswa mendaftar beasiswa.')
            ->emptyStateIcon('heroicon-o-user-group');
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
            'index' => Pages\ListParticipants::route('/'),
            'view' => Pages\ViewParticipant::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    // Disable create and edit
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
}
