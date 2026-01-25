<x-filament-panels::page>
    @php
        $user = auth()->user();
        $participant = $user->participant;

        // Ambil nama dari participant
        $displayName = $participant && $participant->nama_lengkap ? $participant->nama_lengkap : $user->name;

        // Beasiswa Tersedia (yang aktif)
        $availableScholarships = \App\Models\Scholarship::where(function ($query) {
            $query->where('status', 'active')->orWhere('status', 1);
        })->count();

        // Beasiswa yang Diikuti (sudah didaftar)
        $myScholarships = 0;
        if ($participant) {
            $myScholarships = \App\Models\ParticipantScholarship::where('participant_id', $participant->id)->count();
        }

        // Kelengkapan Data Diri (%)
        $dataCompletion = 0;
        if ($participant) {
            $totalFields = 12; // Total field yang harus diisi
            $filledFields = 0;

            if (filled($participant->nim)) {
                $filledFields++;
            }
            if (filled($participant->nama_lengkap)) {
                $filledFields++;
            }
            if (filled($participant->tempat_lahir)) {
                $filledFields++;
            }
            if (filled($participant->tanggal_lahir)) {
                $filledFields++;
            }
            if (filled($participant->jenis_kelamin)) {
                $filledFields++;
            }
            if (filled($participant->agama)) {
                $filledFields++;
            }
            if (filled($participant->no_hp)) {
                $filledFields++;
            }
            if (filled($participant->alamat_lengkap)) {
                $filledFields++;
            }
            if (filled($participant->kota)) {
                $filledFields++;
            }
            if (filled($participant->provinsi)) {
                $filledFields++;
            }
            if (filled($participant->prodi)) {
                $filledFields++;
            }
            if (filled($participant->angkatan)) {
                $filledFields++;
            }

            $dataCompletion = round(($filledFields / $totalFields) * 100);
        }

        // Kelengkapan Persyaratan Beasiswa (%) - DIPERBAIKI
        $requirementCompletion = 0;
        if ($participant) {
            // GUNAKAN DB RAW QUERY untuk memastikan is_complete benar-benar ter-ambil
            $criteriaScore = \DB::table('participant_criteria_scores')
                ->join(
                    'participant_scholarships',
                    'participant_criteria_scores.participant_scholarship_id',
                    '=',
                    'participant_scholarships.id',
                )
                ->where('participant_scholarships.participant_id', $participant->id)
                ->select('participant_criteria_scores.is_complete', 'participant_criteria_scores.submitted_at')
                ->first();

            // Cek is_complete dengan operator == 1 untuk memastikan
            $requirementCompletion = $criteriaScore && $criteriaScore->is_complete == 1 ? 100 : 0;
        }

        // Get beasiswa tersedia (max 3)
        $scholarshipList = \App\Models\Scholarship::where(function ($query) {
            $query->where('status', 'active')->orWhere('status', 1);
        })
            ->latest()
            ->limit(3)
            ->get();
    @endphp

    <style>
        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .icon-float {
            animation: float 3s ease-in-out infinite;
        }

        .progress-ring {
            transition: stroke-dashoffset 0.35s;
            transform: rotate(-90deg);
            transform-origin: 50% 50%;
        }
    </style>

    <div class="space-y-6">

        {{-- WELCOME BANNER --}}
        <div
            class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 p-8 text-white shadow-2xl">
            <div class="absolute right-0 top-0 -mr-10 -mt-10 h-40 w-40 rounded-full bg-white/10"></div>
            <div class="absolute bottom-0 left-0 -mb-10 -ml-10 h-40 w-40 rounded-full bg-white/10"></div>

            <div class="relative z-10">
                <h1 class="text-3xl font-bold mb-2">
                    Selamat Datang, {{ $displayName }}! 👋
                </h1>
                <p class="text-blue-100">
                    {{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
                </p>
            </div>
        </div>

        {{-- STATS CARDS - 4 KOLOM --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Card 1: Beasiswa Tersedia --}}
            <div
                class="card-hover overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-400 to-cyan-500 p-6 text-white shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="rounded-xl bg-white/20 p-3 backdrop-blur-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="text-4xl font-bold">{{ $availableScholarships }}</span>
                </div>

                <h3 class="text-sm font-medium mb-1">Beasiswa Tersedia</h3>
                <p class="text-xs opacity-75">Program yang bisa didaftar</p>
            </div>

            {{-- Card 2: Beasiswa yang Diikuti --}}
            <div
                class="card-hover overflow-hidden rounded-2xl bg-gradient-to-br from-violet-500 to-purple-600 p-6 text-white shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="rounded-xl bg-white/20 p-3 backdrop-blur-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <span class="text-4xl font-bold">{{ $myScholarships }}</span>
                </div>

                <h3 class="text-sm font-medium mb-1">Beasiswa yang Diikuti</h3>
                <p class="text-xs opacity-75">Program yang sudah didaftar</p>
            </div>

            {{-- Card 3: Kelengkapan Data Diri --}}
            <div
                class="card-hover overflow-hidden rounded-2xl bg-gradient-to-br from-pink-500 to-rose-600 p-6 text-white shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="rounded-xl bg-white/20 p-3 backdrop-blur-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div class="text-right">
                        <span class="text-4xl font-bold">{{ $dataCompletion }}%</span>
                    </div>
                </div>

                <h3 class="text-sm font-medium mb-2">Kelengkapan Data Diri</h3>
                <div class="w-full bg-white/20 rounded-full h-2">
                    <div class="bg-white rounded-full h-2 transition-all duration-500"
                        style="width: {{ $dataCompletion }}%"></div>
                </div>
            </div>

            {{-- Card 4: Kelengkapan Persyaratan --}}
            <div
                class="card-hover overflow-hidden rounded-2xl bg-gradient-to-br from-orange-500 to-amber-600 p-6 text-white shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <div class="rounded-xl bg-white/20 p-3 backdrop-blur-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="text-right">
                        <span class="text-4xl font-bold">{{ $requirementCompletion }}%</span>
                    </div>
                </div>

                <h3 class="text-sm font-medium mb-2">Kelengkapan Persyaratan</h3>
                <div class="w-full bg-white/20 rounded-full h-2">
                    <div class="bg-white rounded-full h-2 transition-all duration-500"
                        style="width: {{ $requirementCompletion }}%"></div>
                </div>
            </div>
        </div>

        {{-- INFO CARDS - 2 KOLOM --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Profil Card --}}
            <div
                class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700">
                <div class="bg-gradient-to-r from-blue-500 to-cyan-500 p-4">
                    <h3 class="text-white font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Profil Mahasiswa
                    </h3>
                </div>

                <div class="p-6 space-y-3">
                    <div class="flex items-start gap-3">
                        <div class="rounded-lg bg-blue-50 dark:bg-blue-900/20 p-2">
                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Nama Lengkap</p>
                            <p class="font-semibold text-gray-900 dark:text-white">{{ $displayName }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="rounded-lg bg-purple-50 dark:bg-purple-900/20 p-2">
                            <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Email</p>
                            <p class="font-semibold text-gray-900 dark:text-white">{{ $user->email }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="rounded-lg bg-green-50 dark:bg-green-900/20 p-2">
                            <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs text-gray-500 dark:text-gray-400">NIM</p>
                            <p class="font-semibold text-gray-900 dark:text-white">{{ $participant?->nim ?? '-' }}</p>
                        </div>
                    </div>

                    @if ($participant && $participant->prodi)
                        <div class="flex items-start gap-3">
                            <div class="rounded-lg bg-indigo-50 dark:bg-indigo-900/20 p-2">
                                <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-gray-500 dark:text-gray-400">Program Studi</p>
                                <p class="font-semibold text-gray-900 dark:text-white">{{ $participant->prodi }}</p>
                            </div>
                        </div>
                    @endif

                    {{-- Progress Kelengkapan --}}
                    <div class="pt-3 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-medium text-gray-700 dark:text-gray-300">Kelengkapan Data</span>
                            <span
                                class="text-xs font-bold {{ $dataCompletion == 100 ? 'text-green-600' : 'text-orange-600' }}">
                                {{ $dataCompletion }}%
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="bg-gradient-to-r {{ $dataCompletion == 100 ? 'from-green-500 to-emerald-500' : 'from-orange-500 to-red-500' }} rounded-full h-2 transition-all duration-500"
                                style="width: {{ $dataCompletion }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Skor & Ranking Card --}}
            <div
                class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700">
                <div class="bg-gradient-to-r from-purple-500 to-pink-500 p-4">
                    <h3 class="text-white font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Hasil Seleksi
                    </h3>
                </div>

                <div class="p-6">
                    @if ($finalScore)
                        <div class="text-center mb-6">
                            <div
                                class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 text-white shadow-lg mb-3">
                                <span class="text-2xl font-bold">{{ number_format($finalScore, 2) }}</span>
                            </div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Nilai Akhir</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="text-center p-4 rounded-xl bg-blue-50 dark:bg-blue-900/20">
                                <div class="text-2xl font-bold text-blue-600 dark:text-blue-400 mb-1">
                                    #{{ $ranking }}
                                </div>
                                <p class="text-xs text-gray-600 dark:text-gray-400">Peringkat</p>
                            </div>

                            <div
                                class="text-center p-4 rounded-xl {{ $status === 'Lolos' ? 'bg-green-50 dark:bg-green-900/20' : ($status === 'Tidak Lolos' ? 'bg-red-50 dark:bg-red-900/20' : 'bg-yellow-50 dark:bg-yellow-900/20') }}">
                                <div
                                    class="text-sm font-bold {{ $status === 'Lolos' ? 'text-green-600 dark:text-green-400' : ($status === 'Tidak Lolos' ? 'text-red-600 dark:text-red-400' : 'text-yellow-600 dark:text-yellow-400') }} mb-1">
                                    {{ $status }}
                                </div>
                                <p class="text-xs text-gray-600 dark:text-gray-400">Status</p>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="icon-float inline-block mb-4">
                                <svg class="w-20 h-20 mx-auto text-gray-300 dark:text-gray-600" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <h4 class="font-semibold text-gray-700 dark:text-gray-300 mb-2">Belum Dinilai</h4>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Nilai Anda sedang diproses oleh admin
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- PERINGATAN DATA BELUM LENGKAP --}}
        @if ($dataCompletion < 100)
            <div
                class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-orange-400 to-red-500 p-6 text-white shadow-xl">
                <div class="absolute right-0 top-0 opacity-10">
                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                    </svg>
                </div>

                <div class="relative z-10 flex items-center gap-4">
                    <div class="flex-shrink-0">
                        <div class="rounded-full bg-white/20 p-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold mb-1">Data Diri Belum Lengkap!</h3>
                        <p class="text-white/90 text-sm mb-3">
                            Kelengkapan data Anda saat ini <strong>{{ $dataCompletion }}%</strong>. Lengkapi untuk
                            dapat mendaftar beasiswa.
                        </p>
                        <a href="{{ route('filament.mahasiswa.resources.participants.index') }}"
                            class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2 text-sm font-semibold text-orange-600 shadow-lg transition hover:bg-opacity-90">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Lengkapi Sekarang
                        </a>
                    </div>
                </div>
            </div>
        @endif

        {{-- BEASISWA TERSEDIA --}}
        <div
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700">
            <div class="bg-gradient-to-r from-indigo-500 to-blue-500 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-white flex items-center gap-2">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            Program Beasiswa Tersedia
                        </h2>
                        <p class="text-blue-100 text-sm mt-1">Jelajahi dan daftar beasiswa yang sesuai untuk Anda</p>
                    </div>
                    <a href="{{ route('filament.mahasiswa.resources.participant-scholarships.index') }}"
                        class="rounded-lg bg-white/20 px-4 py-2 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/30">
                        Lihat Semua →
                    </a>
                </div>
            </div>

            <div class="p-6">
                @if ($scholarshipList->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach ($scholarshipList as $beasiswa)
                            @php
                                $isRegistered = false;
                                if ($participant) {
                                    $isRegistered = \App\Models\ParticipantScholarship::where(
                                        'participant_id',
                                        $participant->id,
                                    )
                                        ->where('scholarship_id', $beasiswa->id)
                                        ->exists();
                                }
                            @endphp

                            <div
                                class="card-hover group relative overflow-hidden rounded-xl border-2 border-gray-100 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 transition-all">
                                <div
                                    class="absolute inset-0 bg-gradient-to-br from-blue-500/10 to-purple-500/10 opacity-0 transition-opacity group-hover:opacity-100">
                                </div>

                                <div class="relative z-10">
                                    <div class="mb-3">
                                        <span
                                            class="inline-block rounded-full bg-blue-100 dark:bg-blue-900/30 px-3 py-1 text-xs font-semibold text-blue-700 dark:text-blue-400">
                                            {{ $beasiswa->kode_beasiswa }}
                                        </span>
                                    </div>

                                    <h3 class="font-bold text-gray-900 dark:text-white mb-2 line-clamp-2 min-h-[3rem]">
                                        {{ $beasiswa->nama_beasiswa }}
                                    </h3>

                                    <div class="flex items-center gap-4 text-sm text-gray-600 dark:text-gray-400 mb-4">
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            {{ $beasiswa->tahun }}
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                            {{ $beasiswa->kuota }} orang
                                        </div>
                                    </div>

                                    @if ($isRegistered)
                                        <button disabled
                                            class="w-full rounded-lg bg-gray-100 dark:bg-gray-700 px-4 py-2 text-sm font-semibold text-gray-400 dark:text-gray-500 cursor-not-allowed flex items-center justify-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                            Sudah Terdaftar
                                        </button>
                                    @elseif($dataCompletion == 100)
                                        <a href="{{ route('filament.mahasiswa.resources.participant-scholarships.index') }}"
                                            class="block w-full rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 px-4 py-2 text-center text-sm font-semibold text-white transition hover:from-blue-700 hover:to-purple-700">
                                            Daftar Sekarang
                                        </a>
                                    @else
                                        <a href="{{ route('filament.mahasiswa.resources.participants.index') }}"
                                            class="block w-full rounded-lg bg-orange-500 px-4 py-2 text-center text-sm font-semibold text-white transition hover:bg-orange-600">
                                            Lengkapi Data Diri
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="icon-float inline-block mb-4">
                            <svg class="w-24 h-24 mx-auto text-gray-300 dark:text-gray-600" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            Belum Ada Beasiswa
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Tidak ada program beasiswa yang dibuka saat ini. Silakan cek kembali nanti.
                        </p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</x-filament-panels::page>
