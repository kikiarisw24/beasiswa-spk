<x-filament::page>

    <div class="mb-4 max-w-sm">
        <x-filament::select label="Pilih Beasiswa" wire:model.live="scholarshipId" :options="\App\Models\Scholarship::pluck('name', 'id')" />
    </div>

    <div class="mb-6">
        <canvas id="rankingChart" height="120"></canvas>
    </div>

    {{ $this->table }}

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            let chart;

            window.addEventListener('render-ranking-chart', event => {
                const {
                    labels,
                    scores
                } = event.detail;
                const ctx = document.getElementById('rankingChart');

                if (chart) chart.destroy();

                chart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Skor Akhir',
                            data: scores,
                        }]
                    }
                });
            });
        </script>
    @endpush

</x-filament::page>
