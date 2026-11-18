<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Public\TransparencyController;
use App\Models\ExpenditureReport;
use App\Models\FacilityReview;
use App\Models\FacilitySector;
use App\Models\User;
use App\Services\FinancialService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(FinancialService $fin)
    {
        return view('admin.dashboard', [
            'overview' => $fin->overview(),
            'users' => User::count(),
            'queue' => ExpenditureReport::where('status', 'pending')
                ->with(['sector', 'user'])->latest()->limit(6)->get(),
        ]);
    }

    public function verifications(Request $request)
    {
        $query = ExpenditureReport::with(['sector', 'user']);
        TransparencyController::applyFilters($query, $request);

        if (in_array($request->query('status'), ['pending', 'verified', 'rejected'], true)) {
            $query->where('status', $request->query('status'));
        }

        $query->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END");
        TransparencyController::applySort($query, $request->query('sort'), 'created_at');

        return view('admin.verif-index', [
            'reports' => $query->paginate(12)->withQueryString(),
            'sectors' => FacilitySector::orderBy('sector_name')->get(),
            'pendingCount' => ExpenditureReport::where('status', 'pending')->count(),
        ]);
    }

    public function verification(ExpenditureReport $report)
    {
        $report->load(['sector', 'user', 'verifier']);

        return view('admin.verif-show', compact('report'));
    }

    public function reviews(Request $request)
    {
        $query = FacilityReview::with(['sector', 'user']);
        $status = $request->query('status', 'pending');

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        return view('admin.reviews', [
            'reviews' => $query->latest()->paginate(10)->withQueryString(),
            'status' => $status,
        ]);
    }
}
