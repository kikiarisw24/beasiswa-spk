<?php

namespace App\Services;

use App\Models\ParticipantScore;

class RankingService
{
    public static function getRanking(int $participantId): ?int
    {
        $score = ParticipantScore::where('participant_id', $participantId)->first();

        if (! $score || is_null($score->final_score)) {
            return null;
        }

        return ParticipantScore::where('final_score', '>', $score->final_score)
            ->count() + 1;
    }

    public static function getStatus(int $participantId): string
    {
        $ranking = self::getRanking($participantId);

        if (is_null($ranking)) {
            return 'Belum Dinilai';
        }

        return $ranking <= 5 ? 'Lolos' : 'Tidak Lolos';
    }
}
