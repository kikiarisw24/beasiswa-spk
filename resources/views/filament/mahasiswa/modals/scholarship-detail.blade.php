<div class="space-y-4">
    <div class="grid grid-cols-2 gap-4">
        <div>
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Kode Beasiswa</h4>
            <x-filament::badge color="primary" size="lg">
                {{ $scholarship->kode_beasiswa }}
            </x-filament::badge>
        </div>

        <div>
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Tahun</h4>
            <x-filament::badge color="info" size="lg">
                {{ $scholarship->tahun }}
            </x-filament::badge>
        </div>
    </div>

    <div>
        <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Nama Beasiswa</h4>
        <p class="text-gray-900 dark:text-gray-100 font-semibold text-lg">{{ $scholarship->nama_beasiswa }}</p>
    </div>

    @if ($scholarship->deskripsi)
        <div>
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Deskripsi</h4>
            <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">{{ $scholarship->deskripsi }}</p>
        </div>
    @endif

    <div class="grid grid-cols-2 gap-4">
        <div>
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Kuota Penerima</h4>
            <div class="flex items-center gap-2">
                <x-heroicon-o-users class="w-5 h-5 text-gray-500" />
                <span class="text-gray-900 dark:text-gray-100 font-semibold">{{ $scholarship->kuota }} orang</span>
            </div>
        </div>

        <div>
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Status</h4>
            @if ($scholarship->status == 'active' || $scholarship->status == 1)
                <x-filament::badge color="success" icon="heroicon-o-check-circle">
                    Aktif
                </x-filament::badge>
            @else
                <x-filament::badge color="danger" icon="heroicon-o-x-circle">
                    Tidak Aktif
                </x-filament::badge>
            @endif
        </div>
    </div>

    @if ($scholarship->tanggal_mulai && $scholarship->tanggal_selesai)
        <div>
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Periode Pendaftaran</h4>
            <div class="flex items-center gap-2 text-sm">
                <x-heroicon-o-calendar class="w-5 h-5 text-gray-500" />
                <span class="text-gray-600 dark:text-gray-400">
                    {{ $scholarship->tanggal_mulai->format('d M Y') }} -
                    {{ $scholarship->tanggal_selesai->format('d M Y') }}
                </span>
            </div>
        </div>
    @endif

    <div class="border-t pt-4 mt-4">
        <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Persyaratan Umum</h4>
        <ul class="list-disc list-inside space-y-1 text-sm text-gray-600 dark:text-gray-400">
            <li>Mahasiswa aktif dengan IPK minimal 3.00</li>
            <li>Data diri telah lengkap dan terverifikasi</li>
            <li>Tidak sedang menerima beasiswa full dari pihak lain</li>
            <li>Mengikuti semua tahapan seleksi yang ditetapkan</li>
        </ul>
    </div>

    @php
        $participant = Auth::user()->participant;
        $isRegistered = false;

        if ($participant) {
            $isRegistered = \App\Models\ParticipantScholarship::where('participant_id', $participant->id)
                ->where('scholarship_id', $scholarship->id)
                ->exists();
        }
    @endphp

    @if ($isRegistered)
        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
            <div class="flex items-center gap-2 text-green-700 dark:text-green-400">
                <x-heroicon-o-check-circle class="w-6 h-6" />
                <span class="font-semibold">Anda sudah terdaftar pada beasiswa ini</span>
            </div>
        </div>
    @endif
</div>
