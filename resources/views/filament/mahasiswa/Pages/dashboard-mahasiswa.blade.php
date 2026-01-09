<x-filament::page>
    <div class="space-y-6">

        {{-- HEADER --}}
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold">
                    {{ auth()->user()->name }}
                </h2>
                <p class="text-sm text-gray-500">
                    Mahasiswa
                </p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-filament::button color="danger" type="submit">
                    Logout
                </x-filament::button>
            </form>
        </div>

        {{-- ROW 1 --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-filament::card>
                <h3 class="font-semibold mb-2">Profil Mahasiswa</h3>
                <p>Email: {{ auth()->user()->email }}</p>
                <p>Status Data Diri:
                    <span class="text-green-600 font-semibold">
                        Lengkap
                    </span>
                </p>
            </x-filament::card>

            <x-filament::card>
                <h3 class="font-semibold mb-2">Status Beasiswa</h3>
                <p class="text-blue-600 font-bold">
                    Terdaftar
                </p>
            </x-filament::card>
        </div>

        {{-- ROW 2 --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-filament::card>
                <h3 class="font-semibold mb-2">Skor Seleksi</h3>
                <p class="text-2xl font-bold text-primary">
                    0.00
                </p>
            </x-filament::card>

            <x-filament::card>
                <h3 class="font-semibold mb-2">Timeline Beasiswa</h3>
                <ul class="list-disc ml-4 text-sm">
                    <li>Pendaftaran</li>
                    <li>Seleksi</li>
                    <li>Pengumuman</li>
                </ul>
            </x-filament::card>
        </div>

        {{-- ROW 3 --}}
        <x-filament::card>
            <h3 class="font-semibold mb-2">Pengumuman Terbaru</h3>
            <p class="text-gray-500">
                Belum ada pengumuman.
            </p>
        </x-filament::card>

    </div>
</x-filament::page>
