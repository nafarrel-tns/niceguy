<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Public\TransparencyController;
use App\Http\Requests\ReportRequest;
use App\Models\ExpenditureReport;
use App\Models\FacilitySector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StaffController extends Controller
{
    public function dashboard()
    {
        $base = fn () => ExpenditureReport::where('user_id', auth()->id());

        return view('staff.dashboard', [
            'stats' => [
                'total' => $base()->count(),
                'pending' => $base()->where('status', 'pending')->count(),
                'verified' => $base()->where('status', 'verified')->count(),
                'rejected' => $base()->where('status', 'rejected')->count(),
                'amount' => (float) $base()->sum('amount'),
            ],
            'recent' => $base()->with('sector')->latest('updated_at')->limit(6)->get(),
            'rejected' => $base()->where('status', 'rejected')->with('sector')->latest('updated_at')->limit(3)->get(),
        ]);
    }

    public function index(Request $request)
    {
        $query = ExpenditureReport::where('user_id', auth()->id())->with('sector');
        if ($s = trim((string) $request->query('q'))) {
            $query->where(fn ($w) => $w->where('title', 'like', "%$s%")->orWhere('vendor_name', 'like', "%$s%"));
        }
        if (in_array($request->query('status'), ['pending', 'verified', 'rejected'], true)) {
            $query->where('status', $request->query('status'));
        }
        TransparencyController::applySort($query, $request->query('sort'), 'created_at');

        return view('staff.reports-index', ['reports' => $query->paginate(10)->withQueryString()]);
    }

    public function create()
    {
        return view('staff.report-form', ['report' => null, 'sectors' => FacilitySector::orderBy('sector_name')->get()]);
    }

    public function store(ReportRequest $request)
    {
        DB::transaction(function () use ($request, &$report) {
            $path = $request->file('receipt')->store('receipts'); // disk 'local' = privat
            $report = new ExpenditureReport($request->safe()->only(['title', 'facility_sector_id', 'vendor_name', 'amount']));
            $report->receipt_document = $path;
            $report->user_id = $request->user()->id;
            $report->status = ExpenditureReport::PENDING;
            $report->save();
        });

        return $this->done($request, route('staff.laporan.show', $report), 'Laporan terkirim dan menunggu verifikasi auditor.');
    }

    public function show(ExpenditureReport $report)
    {
        $this->authorize('view', $report);
        $report->load(['sector', 'verifier']);
        return view('staff.report-show', compact('report'));
    }

    public function edit(ExpenditureReport $report)
    {
        $this->authorize('update', $report);
        return view('staff.report-form', ['report' => $report, 'sectors' => FacilitySector::orderBy('sector_name')->get()]);
    }

    public function update(ReportRequest $request, ExpenditureReport $report)
    {
        $this->authorize('update', $report);

        DB::transaction(function () use ($request, $report) {
            $report->fill($request->safe()->only(['title', 'facility_sector_id', 'vendor_name', 'amount']));
            if ($request->hasFile('receipt')) {
                $old = $report->receipt_document;
                $report->receipt_document = $request->file('receipt')->store('receipts');
                if ($old) Storage::disk('local')->delete($old);
            }
            if ($report->status === ExpenditureReport::REJECTED) { // kirim ulang setelah ditolak
                $report->status = ExpenditureReport::PENDING;
                $report->rejection_reason = null;
                $report->verified_by = null;
            }
            $report->save();
        });

        return $this->done($request, route('staff.laporan.show', $report), 'Laporan diperbarui dan menunggu verifikasi.');
    }

    private function done(Request $request, string $url, string $message)
    {
        if ($request->expectsJson()) {
            session()->flash('success', $message);
            return response()->json(['redirect' => $url]);
        }
        return redirect($url)->with('success', $message);
    }
}
