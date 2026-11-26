<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ExpenditureReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function show(Request $request, ExpenditureReport $report)
    {
        abort_unless(Gate::allows('viewDocument', $report), 403, 'Dokumen ini belum dipublikasikan.');
        abort_unless($report->hasDocument() && Storage::disk('local')->exists($report->receipt_document), 404, 'Dokumen tidak ditemukan.');

        $name = $report->reference.'.'.$report->docExtension();
        $disposition = $request->boolean('download') ? 'attachment' : 'inline';

        return Storage::disk('local')->response($report->receipt_document, $name, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=300',
        ], $disposition);
    }
}
