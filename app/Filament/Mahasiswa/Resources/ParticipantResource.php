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
        return $form
            ->schema([
                Forms\Components\Section::make('Data Pribadi')
                    ->description('Informasi identitas diri mahasiswa')
                    ->icon('heroicon-o-user')
                    ->schema([
                        Forms\Components\TextInput::make('nim')
                            ->label('NIM')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(20)
                            ->placeholder('Contoh: 3623110034'),

                        Forms\Components\TextInput::make('nama_lengkap')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Sesuai KTP/Ijazah'),

                        Forms\Components\TextInput::make('tempat_lahir')
                            ->label('Tempat Lahir')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Contoh: Yogyakarta'),

                        Forms\Components\DatePicker::make('tanggal_lahir')
                            ->label('Tanggal Lahir')
                            ->required()
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->maxDate(now()->subYears(16)),

                        Forms\Components\Select::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->required()
                            ->options([
                                'L' => 'Laki-laki',
                                'P' => 'Perempuan',
                            ]),

                        Forms\Components\Select::make('agama')
                            ->label('Agama')
                            ->required()
                            ->options([
                                'Islam' => 'Islam',
                                'Kristen' => 'Kristen',
                                'Katolik' => 'Katolik',
                                'Hindu' => 'Hindu',
                                'Buddha' => 'Buddha',
                                'Konghucu' => 'Konghucu',
                            ])
                            ->searchable(),

                        Forms\Components\TextInput::make('no_hp')
                            ->label('No. HP/WhatsApp')
                            ->required()
                            ->tel()
                            ->maxLength(15)
                            ->placeholder('Contoh: 081234567890')
                            ->prefix('+62'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('Alamat')
                    ->description('Alamat tempat tinggal saat ini')
                    ->icon('heroicon-o-map-pin')
                    ->schema([
                        Forms\Components\Textarea::make('alamat_lengkap')
                            ->label('Alamat Lengkap')
                            ->required()
                            ->rows(3)
                            ->placeholder('Jalan, RT/RW, Kelurahan, Kecamatan')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('kota')
                            ->label('Kota/Kabupaten')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Contoh: Yogyakarta'),

                        Forms\Components\TextInput::make('provinsi')
                            ->label('Provinsi')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Contoh: D.I. Yogyakarta'),

                        Forms\Components\TextInput::make('kode_pos')
                            ->label('Kode Pos')
                            ->maxLength(10)
                            ->placeholder('Contoh: 55281'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('Data Akademik')
                    ->description('Informasi perkuliahan')
                    ->icon('heroicon-o-academic-cap')
                    ->schema([
                        Forms\Components\TextInput::make('prodi')
                            ->label('Program Studi')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Sistem Informasi'),

                        Forms\Components\Select::make('angkatan')
                            ->label('Tahun Angkatan')
                            ->required()
                            ->options(function () {
                                $currentYear = date('Y');
                                $years = [];
                                for ($i = $currentYear; $i >= $currentYear - 10; $i--) {
                                    $years[$i] = $i;
                                }
                                return $years;
                            })
                            ->searchable(),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('Foto Profil')
                    ->description('Upload foto profil (opsional)')
                    ->icon('heroicon-o-camera')
                    ->schema([
                        Forms\Components\FileUpload::make('foto_profil')
                            ->label('Foto Profil')
                            ->image()
                            ->imageEditor()
                            ->circleCropper()
                            ->maxSize(1024)
                            ->directory('foto-profil')
                            ->visibility('private')
                            ->helperText('Format: JPG, PNG. Maksimal 1MB')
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
                Tables\Columns\TextColumn::make('nim')
                    ->label('NIM')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('nama_lengkap') // GANTI DARI user.name KE nama_lengkap
                    ->label('Nama Mahasiswa')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary'),

                Tables\Columns\TextColumn::make('ttl')
                    ->label('Tempat, Tanggal Lahir')
                    ->getStateUsing(function ($record) {
                        if ($record->tempat_lahir && $record->tanggal_lahir) {
                            return $record->tempat_lahir . ', ' .
                                \Carbon\Carbon::parse($record->tanggal_lahir)->format('d M Y');
                        }
                        return '-';
                    })
                    ->searchable(['tempat_lahir']),

                Tables\Columns\TextColumn::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->badge()
                    ->formatStateUsing(fn($state) => $state === 'L' ? 'Laki-laki' : 'Perempuan')
                    ->color(fn($state) => $state === 'L' ? 'info' : 'danger'),

                Tables\Columns\TextColumn::make('prodi')
                    ->label('Program Studi')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil')
                    ->color('warning'),
            ])
            ->bulkActions([
                // Tidak ada bulk actions
            ])
            ->emptyStateHeading('Data Diri Belum Ada')
            ->emptyStateDescription('Silakan lengkapi data diri Anda untuk dapat mendaftar beasiswa.')
            ->emptyStateIcon('heroicon-o-user')
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('Isi Data Diri')
                    ->icon('heroicon-o-plus-circle')
                    ->color('primary'),
            ])
            ->defaultSort('nim');
    }

    public static function canCreate(): bool
    {
        return Auth::check()
            && Auth::user()->participant === null;
    }

    public static function canEdit($record): bool
    {
        return $record->user_id === Auth::id();
    }

    public static function canDelete($record): bool
    {
        return false; // Tidak bisa delete data diri sendiri
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListParticipants::route('/'),
            'create' => Pages\CreateParticipant::route('/create'),
            'edit' => Pages\EditParticipant::route('/{record}/edit'),
        ];
    }
}
