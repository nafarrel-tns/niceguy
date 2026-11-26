<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ExpenditureReport;
use App\Models\FacilityReview;
use App\Models\FacilitySector;
use App\Services\FinancialService;

class HomeController extends Controller
{
    public function index(FinancialService $fin)
    {
        $sectors = FacilitySector::withStats()->orderBy('id')->get();

        return view('public.home', [
            'overview' => $fin->overview(),
            'sectors' => $sectors,
            'featuredSector' => $sectors->sortByDesc('verified')->first(),
            'recent' => ExpenditureReport::verified()->with('sector')->latest('verified_at')->limit(6)->get(),
            'featuredDoc' => ExpenditureReport::verified()->whereNotNull('receipt_document')->with('sector')->latest('verified_at')->first(),
            'reviews' => FacilityReview::approved()->with(['sector', 'user'])->latest()->limit(6)->get(),
            'ratings' => [
                'avg' => FacilityReview::approved()->avg('rating'),
                'count' => FacilityReview::approved()->count(),
            ],
        ]);
    }
}
