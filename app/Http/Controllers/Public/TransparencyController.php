<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ExpenditureReport;
use App\Models\FacilitySector;
use App\Services\FinancialService;
use Illuminate\Http\Request;

class TransparencyController extends Controller
{
    public static function applyFilters($query, Request $request)
    {
        if ($s = trim((string) $request->query('q'))) {
            $refId = preg_match('/^ff-?(\d+)$/i', $s, $m) ? (int) $m[1] : null;
            $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $s).'%';
            $query->where(function ($w) use ($like, $refId) {
                $w->where('title', 'like', $like)->orWhere('vendor_name', 'like', $like);
                if ($refId) {
                    $w->orWhere('id', $refId);
                }
            });
        }
        if ($request->filled('sector')) {
            $query->where('facility_sector_id', (int) $request->query('sector'));
        }
        if ($request->filled('from')) {
            $query->whereDate($request->routeIs('admin.*') ? 'created_at' : 'verified_at', '>=', $request->query('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate($request->routeIs('admin.*') ? 'created_at' : 'verified_at', '<=', $request->query('to'));
        }
        if ($request->filled('min')) {
            $query->where('amount', '>=', (float) $request->query('min'));
        }
        if ($request->filled('max')) {
            $query->where('amount', '<=', (float) $request->query('max'));
        }
        return $query;
    }

    public static function applySort($query, ?string $sort, string $dateColumn = 'verified_at')
    {
        return match ($sort) {
            'oldest' => $query->orderBy($dateColumn),
            'amount_desc' => $query->orderByDesc('amount'),
            'amount_asc' => $query->orderBy('amount'),
            default => $query->orderByDesc($dateColumn),
        };
    }

<<<<<<< HEAD
    /** Halaman Transparansi = ringkasan & sorotan. Daftar lengkap ada di /laporan. */
    public function index(Request $request, FinancialService $fin)
    {
        // Tautan lama (/transparansi?q=...) tetap hidup: arahkan ke direktori laporan.
        $legacy = $request->only(['q', 'sector', 'from', 'to', 'min', 'max', 'sort', 'view', 'page']);
        if (array_filter($legacy, fn ($v) => $v !== null && $v !== '')) {
            return redirect()->route('laporan.index', $legacy);
        }

        $sectors = FacilitySector::withStats()->orderBy('id')->get();

        return view('public.transparansi', [
            'overview' => $fin->overview(),
            'sectors' => $sectors,
            'recent' => ExpenditureReport::verified()->with('sector')->latest('verified_at')->limit(6)->get(),
            'biggest' => ExpenditureReport::verified()->with('sector')->orderByDesc('amount')->limit(5)->get(),
        ]);
    }

    public function directory(Request $request, FinancialService $fin)
    {
=======
    public function index(Request $request, FinancialService $fin)
    {
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
        $query = ExpenditureReport::verified()->with('sector');
        self::applyFilters($query, $request);
        self::applySort($query, $request->query('sort'));

        $reports = $query->paginate(10)->withQueryString();
        $sectors = FacilitySector::orderBy('sector_name')->get();

        $chips = [];
        if ($request->filled('q')) $chips['q'] = 'Kata kunci: '.$request->query('q');
        if ($request->filled('sector')) $chips['sector'] = 'Sektor: '.($sectors->firstWhere('id', (int) $request->query('sector'))?->sector_name ?? '—');
        if ($request->filled('from')) $chips['from'] = 'Dari: '.$request->query('from');
        if ($request->filled('to')) $chips['to'] = 'Sampai: '.$request->query('to');
        if ($request->filled('min')) $chips['min'] = 'Min: '.\App\Support\Fmt::rupiah($request->query('min'));
        if ($request->filled('max')) $chips['max'] = 'Maks: '.\App\Support\Fmt::rupiah($request->query('max'));

<<<<<<< HEAD
        return view('public.laporan-index', [
=======
        return view('public.transparansi', [
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
            'reports' => $reports,
            'sectors' => $sectors,
            'overview' => $fin->overview(),
            'chips' => $chips,
            'view' => $request->query('view', 'ledger') === 'record' ? 'record' : 'ledger',
        ]);
    }

    public function show(ExpenditureReport $report)
    {
        abort_unless($report->status === ExpenditureReport::VERIFIED, 404);
        $report->load(['sector', 'verifier']);

        $sector = FacilitySector::withStats()->find($report->facility_sector_id);
        $related = ExpenditureReport::verified()->where('facility_sector_id', $report->facility_sector_id)
            ->whereKeyNot($report->id)->latest('verified_at')->limit(5)->get();

        return view('public.laporan-show', compact('report', 'sector', 'related'));
    }
}
