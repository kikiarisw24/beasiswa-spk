<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Ranking;
use Filament\Widgets\ChartWidget;

class RankingChart extends ChartWidget
{
    protected static ?string $heading = 'Grafik Ranking Beasiswa';

    protected function getData(): array
    {
        $rankings = Ranking::with('participant')->orderBy('rank')->get();

        return [
            'datasets' => [[
                'label' => 'Nilai Akhir',
                'data' => $rankings->pluck('final_score'),
            ]],
            'labels' => $rankings->pluck('participant.nama_lengkap'),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
