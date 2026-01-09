<?php

namespace App\Exports;

use App\Models\Ranking;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class RankingSayaExport implements FromView
{
    protected int $participantId;
    protected int $scholarshipId;

    public function __construct(int $participantId, int $scholarshipId)
    {
        $this->participantId = $participantId;
        $this->scholarshipId = $scholarshipId;
    }

    public function view(): View
    {
        return view('exports.ranking-saya', [
            'ranking' => Ranking::with(['participant', 'scholarship'])
                ->where('participant_id', $this->participantId)
                ->where('scholarship_id', $this->scholarshipId)
                ->first(),
        ]);
    }
}
