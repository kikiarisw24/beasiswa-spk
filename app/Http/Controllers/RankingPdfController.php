<?php

namespace App\Http\Controllers;

use App\Models\Ranking;
use Barryvdh\DomPDF\Facade\Pdf;

class RankingPdfController extends Controller
{
    public function __invoke(int $scholarshipId)
    {
        $rankings = Ranking::with(['participant', 'scholarship'])
            ->where('scholarship_id', $scholarshipId)
            ->orderBy('rank')
            ->get();

        return Pdf::loadView('pdf.ranking', compact('rankings'))
            ->download('ranking-beasiswa.pdf');
    }
}
