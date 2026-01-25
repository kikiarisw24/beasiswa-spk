<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\UserResource\Pages;
use App\Models\User;
use App\Models\Role;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Kelola Users';

    protected static ?string $modelLabel = 'User';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationGroup = 'Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi User')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Forms\Components\Select::make('role_id')
                            ->label('Role')
                            ->options(Role::pluck('name', 'id'))
                            ->required()
                            ->native(false)
                            ->searchable()
                            ->preload(),

                        Forms\Components\TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->dehydrateStateUsing(fn($state) => filled($state) ? Hash::make($state) : null)
                            ->dehydrated(fn($state) => filled($state))
                            ->required(fn(string $operation): bool => $operation === 'create')
                            ->minLength(6)
                            ->maxLength(255)
                            ->revealable()
                            ->helperText(
                                fn(string $operation): string =>
                                $operation === 'edit'
                                    ? 'Kosongkan jika tidak ingin mengubah password'
                                    : 'Minimal 6 karakter'
                            ),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->icon('heroicon-o-envelope'),

                Tables\Columns\TextColumn::make('role.name')
                    ->label('Role')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'admin' => 'danger',
                        'staf' => 'warning',
                        'pimpinan' => 'success',
                        'mahasiswa' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => ucfirst($state))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Daftar')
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
                Tables\Filters\SelectFilter::make('role_id')
                    ->label('Role')
                    ->options(Role::pluck('name', 'id'))
                    ->native(false),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->before(function (User $record) {
                        // Cek apakah user adalah admin terakhir
                        if ($record->isRole('admin')) {
                            $adminCount = User::whereHas('role', fn($q) => $q->where('name', 'admin'))->count();
                            if ($adminCount <= 1) {
                                Notification::make()
                                    ->danger()
                                    ->title('Tidak dapat menghapus')
                                    ->body('Tidak dapat menghapus admin terakhir.')
                                    ->send();
                                return false;
                            }
                        }

                        // Cek apakah user sedang login
                        if ($record->id === Auth::id()) {
                            Notification::make()
                                ->danger()
                                ->title('Tidak dapat menghapus')
                                ->body('Tidak dapat menghapus user yang sedang login.')
                                ->send();
                            return false;
                        }
                    }),

                Tables\Actions\Action::make('resetPassword')
                    ->label('Reset Password')
                    ->icon('heroicon-o-key')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Reset Password')
                    ->modalDescription('Password akan direset menjadi "password123". User harus mengubahnya setelah login.')
                    ->action(function (User $record) {
                        $record->update([
                            'password' => Hash::make('password123')
                        ]);

                        Notification::make()
                            ->success()
                            ->title('Password berhasil direset')
                            ->body('Password baru: password123')
                            ->send();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->before(function ($records) {
                            // Cek apakah ada admin atau user yang sedang login
                            foreach ($records as $record) {
                                if ($record->id === Auth::id()) {
                                    Notification::make()
                                        ->danger()
                                        ->title('Tidak dapat menghapus')
                                        ->body('Tidak dapat menghapus user yang sedang login.')
                                        ->send();
                                    return false;
                                }
                            }
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
