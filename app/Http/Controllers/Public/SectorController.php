<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ExpenditureReport;
use App\Models\FacilityReview;
use App\Models\FacilitySector;
use Illuminate\Http\Request;

class SectorController extends Controller
{
    public function index(Request $request)
    {
        $sectors = FacilitySector::withStats()->get();

        if ($q = trim((string) $request->query('q'))) {
            $sectors = $sectors->filter(fn ($s) => str_contains(mb_strtolower($s->sector_name.' '.$s->description), mb_strtolower($q)));
        }
        $filter = $request->query('filter');
        if ($filter === 'ulasan') $sectors = $sectors->filter(fn ($s) => $s->approved_count > 0);
        if ($filter === 'laporan') $sectors = $sectors->filter(fn ($s) => $s->verified_count > 0);

        $sectors = match ($request->query('sort')) {
            'anggaran' => $sectors->sortByDesc('total_allocated_budget'),
            'realisasi' => $sectors->sortByDesc('realization'),
            'rating' => $sectors->sortByDesc(fn ($s) => $s->rating ?? 0),
            default => $sectors->sortBy('sector_name'),
        };

        $all = FacilitySector::withStats()->get();

        return view('public.sektor-index', [
            'sectors' => $sectors->values(),
            'totals' => [
                'count' => $all->count(),
                'allocated' => $all->sum('total_allocated_budget'),
                'verified' => $all->sum('verified'),
            ],
        ]);
    }

    public function show(Request $request, FacilitySector $sector)
    {
        $sector = FacilitySector::withStats()->findOrFail($sector->id);

        $timeline = ExpenditureReport::verified()->where('facility_sector_id', $sector->id)->orderBy('verified_at')->get();

        $sort = $request->query('sort', 'newest');
        $reviewsQuery = FacilityReview::approved()->where('facility_sector_id', $sector->id)->with('user');
        match ($sort) {
            'highest' => $reviewsQuery->orderByDesc('rating')->latest(),
            'lowest' => $reviewsQuery->orderBy('rating')->latest(),
            default => $reviewsQuery->latest(),
        };
        $reviews = $reviewsQuery->paginate(8)->withQueryString();

        $distribution = [];
        for ($i = 5; $i >= 1; $i--) {
            $distribution[$i] = FacilityReview::approved()->where('facility_sector_id', $sector->id)->where('rating', $i)->count();
        }

        $myPending = auth()->check()
            ? FacilityReview::where('facility_sector_id', $sector->id)->where('user_id', auth()->id())->where('status', 'pending')->count()
            : 0;

        return view('public.sektor-show', compact('sector', 'timeline', 'reviews', 'distribution', 'sort', 'myPending'));
    }
}
