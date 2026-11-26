<?php

namespace App\Services;

use App\Models\ExpenditureReport;
use App\Models\FacilityReview;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReportWorkflow
{
    public function approve(ExpenditureReport $report, User $admin): void
    {
        DB::transaction(function () use ($report, $admin) {
            $r = ExpenditureReport::whereKey($report->id)->lockForUpdate()->firstOrFail();
            $this->mustBePending($r->status);
            $r->status = ExpenditureReport::VERIFIED;
            $r->verified_by = $admin->id;
            $r->verified_at = now();
            $r->rejection_reason = null;
            $r->save();
        });
    }

    public function reject(ExpenditureReport $report, User $admin, string $reason): void
    {
        DB::transaction(function () use ($report, $admin, $reason) {
            $r = ExpenditureReport::whereKey($report->id)->lockForUpdate()->firstOrFail();
            $this->mustBePending($r->status);
            $r->status = ExpenditureReport::REJECTED;
            $r->verified_by = $admin->id; // admin yang bertanggung jawab
            $r->verified_at = null;
            $r->rejection_reason = $reason;
            $r->save();
        });
    }

    public function moderate(FacilityReview $review, User $admin, string $status, ?string $reason = null): void
    {
        DB::transaction(function () use ($review, $admin, $status, $reason) {
            $r = FacilityReview::whereKey($review->id)->lockForUpdate()->firstOrFail();
            $this->mustBePending($r->status);
            $r->status = $status;
            $r->moderated_by = $admin->id;
            $r->moderation_reason = $reason;
            $r->save();
        });
    }

    private function mustBePending(string $status): void
    {
        if ($status !== 'pending') {
            throw ValidationException::withMessages(['status' => 'Data ini sudah diproses dan tidak dapat diubah lagi.']);
        }
    }
}
