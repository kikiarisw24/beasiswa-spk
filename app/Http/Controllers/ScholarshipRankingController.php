<?php

namespace App\Http\Controllers;

use App\Services\ProfileMatching\ProfileMatchingService;

class ScholarshipRankingController extends Controller
{
    public function index(int $scholarshipId)
    {
        $service = new ProfileMatchingService();
        $ranking = $service->calculate($scholarshipId);

        return view('scholarships.ranking', compact('ranking'));
    }
}
