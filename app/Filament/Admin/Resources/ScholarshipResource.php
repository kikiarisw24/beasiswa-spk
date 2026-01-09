<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ScholarshipResource\Pages;
use App\Models\Criteria;
use App\Models\IdealProfile;
use App\Models\ParticipantScore;
use App\Models\Scholarship;
use App\Services\ProfileMatching\ProfileMatchingService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Table;

class ScholarshipResource extends Resource
{
    protected static ?string $model = Scholarship::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Beasiswa';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\TextInput::make('quota')->numeric()->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nama'),
                Tables\Columns\TextColumn::make('quota')->label('Kuota'),
            ])
            ->actions([
                Action::make('hitung_ranking')
                    ->label('Hitung Ranking')
                    ->icon('heroicon-o-calculator')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function ($record) {

                        if (Criteria::whereNull('factor_type_id')->exists()) {
                            Notification::make()->danger()
                                ->title('Masih ada kriteria tanpa CF/SF')->send();
                            return;
                        }

                        $service = new ProfileMatchingService;
                        $service->calculateAndStore($record->id);

                        Notification::make()
                            ->success()
                            ->title('Ranking berhasil dihitung')
                            ->send();
                    }),

                Action::make('lihat_ranking')
                    ->label('Lihat Ranking')
                    ->icon('heroicon-o-chart-bar')
                    ->url(
                        fn($record) =>
                        route('filament.admin.pages.ranking-beasiswa', [
                            'scholarship_id' => $record->id
                        ])
                    )
                    ->openUrlInNewTab(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListScholarships::route('/'),
            'create' => Pages\CreateScholarship::route('/create'),
            'edit'   => Pages\EditScholarship::route('/{record}/edit'),
        ];
    }
}
