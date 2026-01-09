<?php

namespace App\Filament\Mahasiswa\Resources;

use App\Filament\Mahasiswa\Resources\ParticipantScoreResource\Pages;
use App\Models\ParticipantScore;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\Criteria;

class ParticipantScoreResource extends Resource
{
    protected static ?string $model = ParticipantScore::class;

    protected static ?string $navigationLabel = 'Persyaratan Beasiswa';
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?int $navigationSort = 2;

    /* ===============================
       🔒 AKSES DIKUNCI
    =============================== */

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    /* ===============================
       🔐 QUERY TERKUNCI KE MAHASISWA
    =============================== */

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('participant', function ($query) {
                $query->where('user_id', Auth::id());
            });
    }

    /* ===============================
       FORM INPUT NILAI KRITERIA
    =============================== */

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\Select::make('criteria_id')
                ->label('Kriteria')
                ->options(
                    Criteria::pluck('name', 'id')
                )
                ->required()
                ->unique(
                    table: ParticipantScore::class,
                    column: 'criteria_id',
                    ignoreRecord: true,
                    modifyRuleUsing: fn($rule) =>
                    $rule->where(
                        'participant_id',
                        Auth::user()->participant->id
                    )
                ),

            Forms\Components\TextInput::make('score')
                ->label('Nilai')
                ->numeric()
                ->minValue(0)
                ->maxValue(100)
                ->required(),
        ]);
    }

    /* ===============================
       TABLE
    =============================== */

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('criteria.name')
                    ->label('Persyaratan'),

                Tables\Columns\TextColumn::make('value')
                    ->label('Nilai'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->paginated(false);
    }

    /* ===============================
       PAGE
    =============================== */

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageParticipantScores::route('/'),
        ];
    }
}
