<x-filament::page>

    {{-- =========================
        STATUS KELENGKAPAN DATA
    ========================== --}}
    @if (!$participant)
        <x-filament::alert type="danger" class="mb-4">
            Anda belum terdaftar sebagai peserta beasiswa.
            Silakan lengkapi data diri terlebih dahulu.
        </x-filament::alert>
    @elseif ($filledScores < $totalCriteria)
        <x-filament::alert type="warning" class="mb-4">
            Data penilaian Anda belum lengkap.
            <br>
            <strong>{{ $filledScores }}</strong> dari
            <strong>{{ $totalCriteria }}</strong>
            kriteria telah diisi.
            <br>
            Silakan lengkapi seluruh kriteria agar dapat melihat ranking.
        </x-filament::alert>
    @else
        <x-filament::alert type="success" class="mb-4">
            Data Anda telah lengkap.
            Silakan pilih beasiswa untuk melihat hasil ranking.
        </x-filament::alert>
    @endif

    {{-- =========================
        FILTER BEASISWA
    ========================== --}}
    @if ($participant && $filledScores === $totalCriteria)
        <div class="mb-6 max-w-md">
            <x-filament::input.wrapper>
                <x-filament::input.select wire:model.live="scholarshipId" placeholder="Pilih Beasiswa">
                    @foreach ($scholarships as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>
        </div>
    @endif

    {{-- =========================
        TABLE RANKING
    ========================== --}}
    @if ($scholarshipId && $participant && $filledScores === $totalCriteria)
        {{ $this->table }}
    @endif

</x-filament::page>
