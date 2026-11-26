<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Public\TransparencyController;
use App\Models\ExpenditureReport;
use App\Models\FacilityReview;
use App\Models\FacilitySector;
use App\Models\User;
use App\Services\FinancialService;
<<<<<<< HEAD
use App\Services\ReportWorkflow;
=======
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(FinancialService $fin)
    {
<<<<<<< HEAD
        $sectors = FacilitySector::withStats()->orderBy('id')->get();

        $monthly = ExpenditureReport::verified()->get(['amount', 'verified_at'])
            ->groupBy(fn ($r) => $r->verified_at->format('Y-m'))->sortKeys()
            ->map(fn ($g) => (float) $g->sum('amount'));

        return view('admin.dashboard', [
            'overview' => $fin->overview(),
            'users' => User::count(),
            'pendingReviews' => FacilityReview::where('status', 'pending')->count(),
            'sectors' => $sectors,
            'monthly' => $monthly,
            'queue' => ExpenditureReport::where('status', 'pending')->with(['sector', 'user'])->oldest()->limit(5)->get(),
=======
        return view('admin.dashboard', [
            'overview' => $fin->overview(),
            'users' => User::count(),
            'queue' => ExpenditureReport::where('status', 'pending')
                ->with(['sector', 'user'])->latest()->limit(6)->get(),
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
        ]);
    }

    public function verifications(Request $request)
    {
        $query = ExpenditureReport::with(['sector', 'user']);
        TransparencyController::applyFilters($query, $request);
<<<<<<< HEAD
        if (in_array($request->query('status'), ['pending', 'verified', 'rejected'], true)) {
            $query->where('status', $request->query('status'));
        }
=======

        if (in_array($request->query('status'), ['pending', 'verified', 'rejected'], true)) {
            $query->where('status', $request->query('status'));
        }

>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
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
<<<<<<< HEAD
        return view('admin.verif-show', compact('report'));
    }

    public function approve(ExpenditureReport $report, ReportWorkflow $flow)
    {
        $flow->approve($report, auth()->user());
        return redirect()->route('admin.verifikasi.show', $report)->with('success', 'Laporan diverifikasi dan kini tampil di halaman publik.');
    }

    public function reject(Request $request, ExpenditureReport $report, ReportWorkflow $flow)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'min:5', 'max:500']], [], ['reason' => 'alasan penolakan']);
        $flow->reject($report, auth()->user(), strip_tags($data['reason']));
        return redirect()->route('admin.verifikasi.show', $report)->with('success', 'Laporan ditolak. Staf dapat melihat alasannya.');
    }

=======

        return view('admin.verif-show', compact('report'));
    }

>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
    public function reviews(Request $request)
    {
        $query = FacilityReview::with(['sector', 'user']);
        $status = $request->query('status', 'pending');
<<<<<<< HEAD
        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }
=======

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
        return view('admin.reviews', [
            'reviews' => $query->latest()->paginate(10)->withQueryString(),
            'status' => $status,
        ]);
    }
<<<<<<< HEAD

    public function moderate(Request $request, FacilityReview $review, ReportWorkflow $flow)
    {
        $data = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'reason' => ['nullable', 'required_if:decision,rejected', 'string', 'max:500'],
        ], [], ['reason' => 'alasan moderasi']);

        $flow->moderate($review, auth()->user(), $data['decision'], isset($data['reason']) ? strip_tags($data['reason']) : null);
        return back()->with('success', $data['decision'] === 'approved' ? 'Ulasan disetujui.' : 'Ulasan ditolak.');
    }

    public function users(Request $request)
    {
        $query = User::query();
        if ($s = trim((string) $request->query('q'))) {
            $query->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%"));
        }
        if (in_array($request->query('role'), User::ROLES, true)) {
            $query->where('role', $request->query('role'));
        }
        return view('admin.users', ['users' => $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString()]);
    }

    public function updateRole(Request $request, User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'Anda tidak dapat mengubah peran akun sendiri.');
        $data = $request->validate(['role' => ['required', 'in:'.implode(',', User::ROLES)]]);
        $user->role = $data['role'];
        $user->save();
        return back()->with('success', 'Peran '.$user->name.' diperbarui.');
    }
=======
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
}
