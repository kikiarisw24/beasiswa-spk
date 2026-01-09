<?php

namespace App\Filament\Mahasiswa\Resources;

use App\Filament\Mahasiswa\Resources\ParticipantResource\Pages;
use App\Models\Participant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Placeholder;

class ParticipantResource extends Resource
{
    protected static ?string $model = Participant::class;

    protected static ?string $navigationLabel = 'Data Diri Mahasiswa';
    protected static ?string $navigationIcon = 'heroicon-o-user';
    protected static ?int $navigationSort = 1;

    /**
     * Batasi query hanya data milik user login
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', Auth::id());
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nim')
                ->label('NIM')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(20),

            Forms\Components\TextInput::make('nama_lengkap')
                ->label('Nama Lengkap')
                ->required()
                ->maxLength(100),

            Forms\Components\TextInput::make('prodi')
                ->label('Program Studi')
                ->required()
                ->maxLength(100),

            Forms\Components\TextInput::make('angkatan')
                ->label('Angkatan')
                ->numeric()
                ->required(),

            Forms\Components\TextInput::make('ipk')
                ->label('IPK')
                ->numeric()
                ->minValue(0)
                ->maxValue(4)
                ->step(0.01)
                ->required(),

            Forms\Components\TextInput::make('penghasilan_orangtua')
                ->label('Penghasilan Orang Tua')
                ->numeric()
                ->required(),

            Forms\Components\TextInput::make('jumlah_tanggungan')
                ->label('Jumlah Tanggungan')
                ->numeric()
                ->required(),

            Forms\Components\Textarea::make('prestasi')
                ->label('Prestasi')
                ->rows(3)
                ->nullable(),
            Placeholder::make('warning')
                ->content('Lengkapi data diri untuk dapat mendaftar beasiswa.')
                ->visible(
                    fn() =>
                    auth::user()?->participant &&
                        ! auth::user()->participant->isComplete()
                ),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nim')->label('NIM'),
                Tables\Columns\TextColumn::make('nama_lengkap')->label('Nama'),
                Tables\Columns\TextColumn::make('prodi')->label('Prodi'),
                Tables\Columns\TextColumn::make('angkatan'),
                Tables\Columns\TextColumn::make('ipk'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListParticipants::route('/'),
            'create' => Pages\CreateParticipant::route('/create'),
            'edit'   => Pages\EditParticipant::route('/{record}/edit'),
        ];
    }
}
