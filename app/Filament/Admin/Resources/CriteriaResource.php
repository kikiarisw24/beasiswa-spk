<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\CriteriaResource\Pages;
use App\Models\Criteria;
use App\Models\FactorType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CriteriaResource extends Resource
{
    protected static ?string $model = Criteria::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'Kelola Kriteria';

    protected static ?string $modelLabel = 'Kriteria';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationGroup = 'Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Kriteria')
                    ->schema([
                        Forms\Components\TextInput::make('code')
                            ->label('Kode Kriteria')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(10)
                            ->placeholder('C1, C2, C3, ...')
                            ->helperText('Contoh: C1, C2, C3'),

                        Forms\Components\TextInput::make('name')
                            ->label('Nama Kriteria')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('IPK, Penghasilan Orang Tua, dll'),

                        Forms\Components\Select::make('type')
                            ->label('Tipe')
                            ->options([
                                'benefit' => 'Benefit (Semakin tinggi semakin baik)',
                                'cost' => 'Cost (Semakin rendah semakin baik)',
                            ])
                            ->required()
                            ->native(false)
                            ->helperText('Benefit: IPK, Prestasi | Cost: Penghasilan'),

                        Forms\Components\Select::make('factor_type_id')
                            ->label('Factor Type')
                            ->options(FactorType::pluck('name', 'id'))
                            ->required()
                            ->native(false)
                            ->helperText('CF (Core Factor) atau SF (Secondary Factor)'),

                        Forms\Components\TextInput::make('weight')
                            ->label('Bobot (%)')
                            ->numeric()
                            ->required()
                            ->minValue(0)
                            ->maxValue(100)
                            ->step(0.01)
                            ->suffix('%')
                            ->helperText('Bobot kriteria dalam factor type-nya (total harus 100%)'),

                        Forms\Components\TextInput::make('target_value')
                            ->label('Target Value')
                            ->numeric()
                            ->required()
                            ->step(0.01)
                            ->helperText('Nilai ideal/target untuk kriteria ini'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Penjelasan')
                    ->schema([
                        Forms\Components\Placeholder::make('info')
                            ->content('
**Tipe Kriteria:**
- **Benefit**: Semakin tinggi nilainya semakin baik (contoh: IPK, Prestasi)
- **Cost**: Semakin rendah nilainya semakin baik (contoh: Penghasilan Orang Tua)

**Factor Type:**
- **CF (Core Factor)**: Kriteria utama dengan bobot 60%
- **SF (Secondary Factor)**: Kriteria pendukung dengan bobot 40%

**Target Value:**
- Nilai ideal yang diinginkan untuk kriteria tersebut
- Contoh: IPK = 3.5, Penghasilan = 2000000
                            ')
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
                Tables\Columns\TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Kriteria')
                    ->searchable()
                    ->sortable()
                    ->description(
                        fn(Criteria $record): string =>
                        ucfirst($record->type)
                    ),

                Tables\Columns\TextColumn::make('factorType.name')
                    ->label('Factor Type')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'CF' => 'success',
                        'SF' => 'warning',
                        default => 'gray',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('weight')
                    ->label('Bobot')
                    ->formatStateUsing(fn($state) => number_format($state, 2) . '%')
                    ->sortable(),

                Tables\Columns\TextColumn::make('target_value')
                    ->label('Target')
                    ->formatStateUsing(fn($state) => number_format($state, 2))
                    ->sortable(),

                Tables\Columns\IconColumn::make('type')
                    ->label('Tipe')
                    ->icon(fn(string $state): string => match ($state) {
                        'benefit' => 'heroicon-o-arrow-trending-up',
                        'cost' => 'heroicon-o-arrow-trending-down',
                        default => 'heroicon-o-question-mark-circle',
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'benefit' => 'success',
                        'cost' => 'danger',
                        default => 'gray',
                    })
                    ->tooltip(
                        fn(Criteria $record): string =>
                        $record->type === 'benefit'
                            ? 'Benefit - Semakin tinggi semakin baik'
                            : 'Cost - Semakin rendah semakin baik'
                    ),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('factor_type_id')
                    ->label('Factor Type')
                    ->options(FactorType::pluck('name', 'id'))
                    ->native(false),

                Tables\Filters\SelectFilter::make('type')
                    ->label('Tipe')
                    ->options([
                        'benefit' => 'Benefit',
                        'cost' => 'Cost',
                    ])
                    ->native(false),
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
            ->defaultSort('code');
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
            'index' => Pages\ListCriteria::route('/'),
            'create' => Pages\CreateCriteria::route('/create'),
            'edit' => Pages\EditCriteria::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
