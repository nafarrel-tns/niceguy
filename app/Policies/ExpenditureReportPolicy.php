<?php

namespace App\Policies;

use App\Models\ExpenditureReport;
use App\Models\User;

class ExpenditureReportPolicy
{
    /** Dokumen publik hanya untuk laporan verified; selain itu pemilik atau admin. */
    public function viewDocument(?User $user, ExpenditureReport $report): bool
    {
        if ($report->status === ExpenditureReport::VERIFIED) {
            return true;
        }
        return $user && ($user->isAdmin() || $user->id === $report->user_id);
    }

    public function view(User $user, ExpenditureReport $report): bool
    {
        return $user->isAdmin() || $user->id === $report->user_id;
    }

    public function update(User $user, ExpenditureReport $report): bool
    {
        return $user->isStaff()
            && $user->id === $report->user_id
            && $report->status !== ExpenditureReport::VERIFIED;
    }
}
