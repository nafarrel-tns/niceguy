<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewRequest;
use App\Models\ExpenditureReport;
use App\Models\FacilityReview;
use App\Models\FacilitySector;
use App\Services\FinancialService;

class StudentController extends Controller
{
    public function dashboard(FinancialService $fin)
    {
        $user = auth()->user();
        $mine = FacilityReview::where('user_id', $user->id);

        return view('student.dashboard', [
            'overview' => $fin->overview(),
            'sectors' => FacilitySector::withStats()->orderBy('id')->get(),
            'myReviews' => FacilityReview::where('user_id', $user->id)->with('sector')->latest()->limit(5)->get(),
            'counts' => [
                'pending' => (clone $mine)->where('status', 'pending')->count(),
                'approved' => (clone $mine)->where('status', 'approved')->count(),
                'rejected' => (clone $mine)->where('status', 'rejected')->count(),
            ],
            'recent' => ExpenditureReport::verified()->with('sector')->latest('verified_at')->limit(5)->get(),
        ]);
    }

    public function choose()
    {
        return view('student.reviews-index', ['sectors' => FacilitySector::withStats()->orderBy('id')->get()]);
    }

    public function mine()
    {
        $reviews = FacilityReview::where('user_id', auth()->id())->with('sector')->latest()->paginate(10);
        return view('student.reviews-mine', compact('reviews'));
    }

    public function show(FacilityReview $review)
    {
        $this->authorize('view', $review);
        $review->load('sector');
        return view('student.review-show', compact('review'));
    }

    public function store(ReviewRequest $request, FacilitySector $sector)
    {
        $review = new FacilityReview([
            'facility_sector_id' => $sector->id,
            'rating' => (int) $request->input('rating'),
            'review_comment' => strip_tags($request->input('review_comment')),
        ]);
        $review->user_id = $request->user()->id;
        $review->status = 'pending';
        $review->save();

        return back()->with('success', 'Ulasan terkirim dan menunggu moderasi sebelum dipublikasikan.');
    }
}
