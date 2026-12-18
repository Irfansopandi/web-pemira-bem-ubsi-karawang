<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\ElectionService;
use Illuminate\View\View;

class ElectionResultController extends Controller
{
    public function __construct(
        protected ElectionService $electionService,
    ) {}

    /**
     * Tampilkan halaman pengumuman hasil pemilihan dengan animasi reveal (standalone URL).
     */
    public function index(): View
    {
        $period = $this->electionService->getActivePeriod() ?? $this->electionService->getLatestPeriod();

        $tally = $period
            ? $this->electionService->getTally($period)->sortByDesc('vote_count')->values()
            : collect();

        $stats = $period
            ? $this->electionService->getParticipationStats($period)
            : [
                'total_students' => 0,
                'total_present' => 0,
                'total_voted' => 0,
                'total_not_voted' => 0,
                'turnout_percentage' => 0,
            ];

        $totalVotes = (int) $tally->sum('vote_count');
        $topVotes = $totalVotes > 0 ? (int) ($tally->first()['vote_count'] ?? 0) : 0;
        $winnerIds = $topVotes > 0
            ? $tally->filter(fn ($item) => (int) $item['vote_count'] === $topVotes)->pluck('id')->values()->all()
            : [];

        return view('public.results', [
            'period' => $period,
            'tally' => $tally,
            'stats' => $stats,
            'totalVotes' => $totalVotes,
            'topVotes' => $topVotes,
            'winnerIds' => $winnerIds,
            'isTie' => count($winnerIds) > 1,
        ]);
    }
}
