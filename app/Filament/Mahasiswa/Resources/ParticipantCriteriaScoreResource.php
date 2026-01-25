<?php

namespace App\Filament\Mahasiswa\Resources;

use App\Filament\Mahasiswa\Resources\ParticipantCriteriaScoreResource\Pages;
use App\Models\ParticipantCriteriaScore;
use App\Models\ParticipantScholarship;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ParticipantCriteriaScoreResource extends Resource
{
    protected static ?string $model = ParticipantCriteriaScore::class;

    protected static ?string $navigationLabel = 'Persyaratan Beasiswa';
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?int $navigationSort = 3;
    protected static ?string $pluralLabel = 'Persyaratan Beasiswa';

    public static function shouldRegisterNavigation(): bool
    {
        // Tampilkan menu untuk semua mahasiswa yang sudah login
        if (!Auth::check()) {
            return false;
        }

        // Tampilkan selalu, tidak perlu cek apakah sudah daftar beasiswa atau belum
        return true;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Pilih Beasiswa')
                    ->schema([
                        Forms\Components\Select::make('participant_scholarship_id')
                            ->label('Program Beasiswa')
                            ->required()
                            ->options(function () {
                                // Tambahkan pengecekan Auth
                                if (!Auth::check()) {
                                    return [];
                                }

                                $participant = Auth::user()->participant;

                                if (!$participant) {
                                    return [];
                                }

                                return ParticipantScholarship::where('participant_id', $participant->id)
                                    ->with('scholarship')
                                    ->get()
                                    ->mapWithKeys(function ($ps) {
                                        return [$ps->id => $ps->scholarship->nama_beasiswa . ' (' . $ps->scholarship->tahun . ')'];
                                    });
                            })
                            ->searchable()
                            ->disabled(fn($record) => $record !== null)
                            ->helperText('Pilih beasiswa yang ingin Anda isi persyaratannya'),
                    ])
                    ->collapsible(),

                Forms\Components\Section::make('A. KRITERIA AKADEMIK')
                    ->description('Data akademik mahasiswa')
                    ->icon('heroicon-o-academic-cap')
                    ->schema([
                        Forms\Components\TextInput::make('ipk')
                            ->label('IPK (Indeks Prestasi Kumulatif)')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(4)
                            ->step(0.01)
                            ->placeholder('Contoh: 4.00'),

                        Forms\Components\Select::make('semester_aktif')
                            ->label('Semester Aktif')
                            ->required()
                            ->options([
                                1 => 'Semester 1',
                                2 => 'Semester 2',
                                3 => 'Semester 3',
                                4 => 'Semester 4',
                                5 => 'Semester 5',
                            ])
                            ->searchable(),

                        Forms\Components\Select::make('prestasi_akademik')
                            ->label('Prestasi Akademik')
                            ->required()
                            ->options([
                                5 => 'Juara 1-3 Nasional/Internasional',
                                4 => 'Juara 1-3 Regional/Provinsi',
                                3 => 'Juara 1-3 Lokal/Kampus',
                                2 => 'Peserta lomba akademik',
                                1 => 'Tidak ada prestasi akademik',
                            ])
                            ->helperText('Pencapaian dalam lomba/kompetisi akademik'),

                        Forms\Components\FileUpload::make('file_prestasi_akademik')
                            ->label('Bukti Prestasi Akademik')
                            ->image()
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->maxSize(2048)
                            ->directory('persyaratan/prestasi-akademik')
                            ->visibility('private')
                            ->helperText('Upload sertifikat/bukti prestasi (PDF/Gambar, max 2MB)')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('B. KRITERIA EKONOMI')
                    ->description('Kondisi ekonomi keluarga')
                    ->icon('heroicon-o-banknotes')
                    ->schema([
                        Forms\Components\TextInput::make('penghasilan_orangtua')
                            ->label('Penghasilan Orangtua per Bulan')
                            ->required()
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(0)
                            ->placeholder('Contoh: 1000000'),

                        Forms\Components\TextInput::make('jumlah_tanggungan')
                            ->label('Jumlah Tanggungan Keluarga')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->suffix('orang')
                            ->placeholder('Contoh: 1'),

                        Forms\Components\Select::make('status_rumah')
                            ->label('Status Kepemilikan Rumah')
                            ->required()
                            ->options([
                                5 => 'Menumpang/Tidak punya rumah',
                                4 => 'Sewa/Kontrak',
                                3 => 'Milik sendiri (masih kredit/cicilan)',
                                2 => 'Milik sendiri (lunas, kondisi sederhana)',
                                1 => 'Milik sendiri (lunas, kondisi baik/mewah)',
                            ]),

                        Forms\Components\Select::make('pekerjaan_orangtua')
                            ->label('Pekerjaan Orangtua')
                            ->required()
                            ->options([
                                5 => 'Buruh harian/Petani penggarap/Tidak bekerja',
                                4 => 'Petani/Nelayan/Pedagang kecil',
                                3 => 'Wiraswasta/Pedagang menengah',
                                2 => 'Pegawai swasta/Honorer',
                                1 => 'PNS/TNI/POLRI/Profesional tetap',
                            ]),

                        Forms\Components\Select::make('kepemilikan_aset')
                            ->label('Kepemilikan Aset Keluarga')
                            ->required()
                            ->options([
                                5 => 'Tidak punya aset sama sekali',
                                4 => 'Punya 1 aset minimal (sepeda motor tua)',
                                3 => 'Punya 2 aset (motor + tanah kecil)',
                                2 => 'Punya 3+ aset (motor, tanah, tabungan)',
                                1 => 'Punya banyak aset (mobil, properti, investasi)',
                            ]),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('C. AKTIVITAS & KONTRIBUSI')
                    ->description('Kegiatan dan pencapaian non-akademik')
                    ->icon('heroicon-o-user-group')
                    ->schema([
                        Forms\Components\Select::make('keaktifan_organisasi')
                            ->label('Keaktifan Organisasi')
                            ->required()
                            ->options([
                                5 => 'Ketua/Wakil Ketua organisasi tingkat universitas',
                                4 => 'Pengurus Inti (Sekretaris, Bendahara) universitas',
                                3 => 'Koordinator Bidang/Ketua tingkat fakultas/jurusan',
                                2 => 'Anggota aktif organisasi',
                                1 => 'Tidak aktif di organisasi',
                            ]),

                        Forms\Components\TextInput::make('keikutsertaan_event')
                            ->label('Keikutsertaan Event Kampus')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->suffix('event/semester')
                            ->placeholder('Contoh: 1'),

                        Forms\Components\Select::make('prestasi_non_akademik')
                            ->label('Prestasi Non-Akademik')
                            ->required()
                            ->options([
                                5 => 'Juara 1-3 Nasional/Internasional',
                                4 => 'Juara 1-3 Regional/Provinsi',
                                3 => 'Juara 1-3 Lokal/Kampus',
                                2 => 'Peserta kompetisi non-akademik',
                                1 => 'Tidak ada prestasi',
                            ])
                            ->helperText('Olahraga, seni, keagamaan, sosial'),

                        Forms\Components\FileUpload::make('file_prestasi_non_akademik')
                            ->label('Bukti Prestasi Non-Akademik')
                            ->image()
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->maxSize(2048)
                            ->directory('persyaratan/prestasi-non-akademik')
                            ->visibility('private')
                            ->helperText('Upload sertifikat/bukti prestasi (PDF/Gambar, max 2MB)')
                            ->columnSpanFull(),

                        Forms\Components\Select::make('kontribusi_sosial')
                            ->label('Kontribusi Sosial')
                            ->required()
                            ->options([
                                5 => 'Aktif volunteer reguler (> 10 kegiatan/tahun)',
                                4 => 'Sering volunteer (5-10 kegiatan/tahun)',
                                3 => 'Pernah volunteer (1-4 kegiatan/tahun)',
                                2 => 'Donatur/supporter kegiatan sosial',
                                1 => 'Tidak ada kontribusi sosial',
                            ]),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('D. PENDUKUNG')
                    ->description('Data pendukung lainnya')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        Forms\Components\Select::make('riwayat_beasiswa')
                            ->label('Riwayat Penerima Beasiswa')
                            ->required()
                            ->options([
                                5 => 'Belum pernah dapat beasiswa sama sekali',
                                4 => 'Pernah dapat 1x, IPK naik setelahnya',
                                3 => 'Pernah dapat 1x, IPK stabil',
                                2 => 'Pernah dapat 2x atau IPK turun',
                                1 => 'Sering dapat (>2x), performa menurun',
                            ]),

                        Forms\Components\TextInput::make('jarak_tempat_tinggal')
                            ->label('Jarak Tempat Tinggal ke Kampus')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->step(0.1)
                            ->suffix('KM')
                            ->placeholder('Contoh: 25.5'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('E. KELENGKAPAN DOKUMEN')
                    ->description('Upload semua dokumen persyaratan beasiswa')
                    ->icon('heroicon-o-folder-open')
                    ->schema([
                        Forms\Components\FileUpload::make('file_ktp_mahasiswa')
                            ->label('1. KTP Mahasiswa')
                            ->image()
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->maxSize(2048)
                            ->directory('persyaratan/dokumen')
                            ->visibility('private'),

                        Forms\Components\FileUpload::make('file_kartu_keluarga')
                            ->label('2. Kartu Keluarga (KK)')
                            ->image()
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->maxSize(2048)
                            ->directory('persyaratan/dokumen')
                            ->visibility('private'),

                        Forms\Components\FileUpload::make('file_sktm')
                            ->label('3. Surat Keterangan Tidak Mampu (SKTM)')
                            ->image()
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->maxSize(2048)
                            ->directory('persyaratan/dokumen')
                            ->visibility('private'),

                        Forms\Components\FileUpload::make('file_slip_gaji')
                            ->label('4. Slip Gaji/Surat Keterangan Penghasilan Orangtua')
                            ->image()
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->maxSize(2048)
                            ->directory('persyaratan/dokumen')
                            ->visibility('private'),

                        Forms\Components\FileUpload::make('file_rekening_listrik')
                            ->label('5. Rekening Listrik 3 Bulan Terakhir')
                            ->image()
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->maxSize(2048)
                            ->directory('persyaratan/dokumen')
                            ->visibility('private'),

                        Forms\Components\FileUpload::make('file_foto_rumah_depan')
                            ->label('6. Foto Rumah Tampak Depan')
                            ->image()
                            ->acceptedFileTypes(['image/*'])
                            ->maxSize(2048)
                            ->directory('persyaratan/dokumen')
                            ->visibility('private'),

                        Forms\Components\FileUpload::make('file_foto_rumah_dalam')
                            ->label('7. Foto Rumah Tampak Dalam')
                            ->image()
                            ->acceptedFileTypes(['image/*'])
                            ->maxSize(2048)
                            ->directory('persyaratan/dokumen')
                            ->visibility('private'),

                        Forms\Components\FileUpload::make('file_ktp_orangtua')
                            ->label('8. KTP Orangtua')
                            ->image()
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->maxSize(2048)
                            ->directory('persyaratan/dokumen')
                            ->visibility('private'),

                        Forms\Components\FileUpload::make('file_transkrip_nilai')
                            ->label('9. Transkrip Nilai/KHS Terakhir')
                            ->image()
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->maxSize(2048)
                            ->directory('persyaratan/dokumen')
                            ->visibility('private'),

                        Forms\Components\FileUpload::make('file_sertifikat_prestasi')
                            ->label('10. Sertifikat Prestasi (jika ada)')
                            ->image()
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->maxSize(2048)
                            ->directory('persyaratan/dokumen')
                            ->visibility('private'),

                        Forms\Components\FileUpload::make('file_surat_aktif_kuliah')
                            ->label('11. Surat Keterangan Aktif Kuliah')
                            ->image()
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->maxSize(2048)
                            ->directory('persyaratan/dokumen')
                            ->visibility('private'),

                        Forms\Components\FileUpload::make('file_bukti_rumah')
                            ->label('12. Bukti Kepemilikan Rumah/Surat Kontrak')
                            ->image()
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->maxSize(2048)
                            ->directory('persyaratan/dokumen')
                            ->visibility('private'),

                        Forms\Components\FileUpload::make('file_surat_kerja_orangtua')
                            ->label('13. Surat Keterangan Pekerjaan Orangtua')
                            ->image()
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->maxSize(2048)
                            ->directory('persyaratan/dokumen')
                            ->visibility('private'),

                        Forms\Components\FileUpload::make('file_pas_foto')
                            ->label('14. Pas Foto 3x4 (2 lembar)')
                            ->image()
                            ->acceptedFileTypes(['image/*'])
                            ->maxSize(2048)
                            ->directory('persyaratan/dokumen')
                            ->visibility('private'),

                        Forms\Components\FileUpload::make('file_surat_pernyataan')
                            ->label('15. Surat Pernyataan Tidak Menerima Beasiswa Full Lain')
                            ->image()
                            ->acceptedFileTypes(['application/pdf', 'image/*'])
                            ->maxSize(2048)
                            ->directory('persyaratan/dokumen')
                            ->visibility('private'),

                        Forms\Components\Placeholder::make('info_kelengkapan')
                            ->label('Informasi')
                            ->content('Kelengkapan dokumen akan dihitung otomatis berdasarkan file yang Anda upload.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(function () {
                // Tambahkan pengecekan Auth
                if (!Auth::check()) {
                    return ParticipantCriteriaScore::query()->whereRaw('1 = 0'); // Return empty query
                }

                $participant = Auth::user()->participant;

                if (!$participant) {
                    return ParticipantCriteriaScore::query()->whereRaw('1 = 0'); // Return empty query
                }

                return ParticipantCriteriaScore::query()
                    ->whereHas('participantScholarship', function ($query) use ($participant) {
                        $query->where('participant_id', $participant->id);
                    })
                    ->with(['participantScholarship.scholarship']);
            })
            ->columns([
                Tables\Columns\TextColumn::make('participantScholarship.scholarship.nama_beasiswa')
                    ->label('Beasiswa')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('participantScholarship.scholarship.tahun')
                    ->label('Tahun')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('is_complete')
                    ->label('Status')
                    ->getStateUsing(fn($record) => $record->is_complete ? 'Lengkap' : 'Belum Lengkap')
                    ->colors([
                        'success' => 'Lengkap',
                        'warning' => 'Belum Lengkap',
                    ])
                    ->icons([
                        'heroicon-o-check-circle' => 'Lengkap',
                        'heroicon-o-clock' => 'Belum Lengkap',
                    ]),

                Tables\Columns\TextColumn::make('submitted_at')
                    ->label('Disubmit')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                //
            ])
            ->emptyStateHeading('Belum Ada Data Persyaratan')
            ->emptyStateDescription('Silakan daftar beasiswa terlebih dahulu, kemudian isi persyaratan beasiswa')
            ->emptyStateIcon('heroicon-o-clipboard-document-list')
            ->emptyStateActions([
                Tables\Actions\Action::make('daftar_beasiswa')
                    ->label('Daftar Beasiswa Dulu')
                    ->icon('heroicon-o-academic-cap')
                    ->url(fn() => route('filament.mahasiswa.resources.participant-scholarships.index'))
                    ->color('primary'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListParticipantCriteriaScores::route('/'),
            'create' => Pages\CreateParticipantCriteriaScore::route('/create'),
            'edit' => Pages\EditParticipantCriteriaScore::route('/{record}/edit'),
            'view' => Pages\ViewParticipantCriteriaScore::route('/{record}'),
        ];
    }
}
