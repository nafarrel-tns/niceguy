<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SectorRequest;
use App\Models\FacilitySector;

class SectorAdminController extends Controller
{
    public function index()
    {
        return view('admin.sectors-index', ['sectors' => FacilitySector::withStats()->withCount(['reports', 'reviews'])->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.sector-form', ['sector' => null]);
    }

    public function store(SectorRequest $request)
    {
        FacilitySector::create($request->validated());
        return redirect()->route('admin.sektor.index')->with('success', 'Sektor ditambahkan.');
    }

    public function edit(FacilitySector $sector)
    {
        $sector->loadCount(['reports', 'reviews']);
        return view('admin.sector-form', [
            'sector' => $sector,
            'reports' => $sector->reports()->latest()->limit(8)->get(),
            'reviews' => $sector->reviews()->with('user')->latest()->limit(8)->get(),
        ]);
    }

    public function update(SectorRequest $request, FacilitySector $sector)
    {
        $sector->update($request->validated());
        return redirect()->route('admin.sektor.index')->with('success', 'Sektor diperbarui.');
    }

    public function destroy(FacilitySector $sector)
    {
        if ($sector->reports()->exists() || $sector->reviews()->exists()) {
            return back()->with('error', 'Sektor tidak dapat dihapus karena memiliki laporan atau ulasan terkait.');
        }
        $sector->delete();
        return redirect()->route('admin.sektor.index')->with('success', 'Sektor dihapus.');
    }
}
