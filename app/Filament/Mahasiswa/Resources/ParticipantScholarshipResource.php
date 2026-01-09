<?php

namespace App\Filament\Mahasiswa\Resources;

use App\Filament\Mahasiswa\Resources\ParticipantScholarshipResource\Pages;
use App\Models\ParticipantScholarship;
use App\Models\Scholarship;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Filament\Facades\Filament;

class ParticipantScholarshipResource extends Resource
{
    protected static ?string $model = ParticipantScholarship::class;

    protected static ?string $navigationLabel = 'Daftar Beasiswa';
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?int $navigationSort = 2;

    public static function shouldRegisterNavigation(): bool
    {
        $user = Filament::auth()->user();

        if (! $user) {
            return false;
        }

        $user->loadMissing('participant');

        return
            $user->isMahasiswa()
            && $user->participant
            && $user->participant->isComplete();
    }

    /* =========================
     | FORM
     ========================= */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('scholarship_id')
                ->label('Program Beasiswa')
                ->options(
                    Scholarship::query()
                        ->where('is_active', true)
                        ->pluck('name', 'id')
                )
                ->required()
                ->searchable()
                ->unique(
                    table: ParticipantScholarship::class,
                    column: 'scholarship_id',
                    ignoreRecord: true,
                    modifyRuleUsing: function ($rule) {
                        $participant = Auth::user()?->participant;

                        if ($participant) {
                            $rule->where('participant_id', $participant->id);
                        }

                        return $rule;
                    }
                ),
        ]);
    }

    /* =========================
     | TABLE
     ========================= */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('scholarship.name')
                    ->label('Nama Beasiswa')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Daftar')
                    ->date()
                    ->sortable(),
            ])
            ->actions([])
            ->bulkActions([]);
    }

    /* =========================
     | QUERY KHUSUS MAHASISWA
     ========================= */
    public static function getEloquentQuery(): Builder
    {
        $participant = Auth::user()?->participant;

        return parent::getEloquentQuery()
            ->when(
                $participant,
                fn($query) => $query->where('participant_id', $participant->id),
                fn($query) => $query->whereRaw('1 = 0') // belum isi data diri
            );
    }

    public static function canViewAny(): bool
    {
        $user = Auth::user();

        return $user
            && $user->isMahasiswa()
            && $user->participant
            && $user->participant->isComplete();
    }

    /* =========================
     | PAGES
     ========================= */
    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListParticipantScholarships::route('/'),
            'create' => Pages\CreateParticipantScholarship::route('/create'),
        ];
    }
}
