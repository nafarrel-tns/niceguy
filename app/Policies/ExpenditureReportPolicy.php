<?php

namespace App\Policies;

use App\Models\ExpenditureReport;
use App\Models\User;

class ExpenditureReportPolicy
{
<<<<<<< HEAD
    /** Dokumen publik hanya untuk laporan verified; selain itu pemilik atau admin. */
=======
    /** Dokumen publik hanya untuk laporan terverifikasi; selain itu pemilik atau admin. */
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
    public function viewDocument(?User $user, ExpenditureReport $report): bool
    {
        if ($report->status === ExpenditureReport::VERIFIED) {
            return true;
        }
<<<<<<< HEAD
=======

>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
        return $user && ($user->isAdmin() || $user->id === $report->user_id);
    }

    public function view(User $user, ExpenditureReport $report): bool
    {
        return $user->isAdmin() || $user->id === $report->user_id;
    }
<<<<<<< HEAD

    public function update(User $user, ExpenditureReport $report): bool
    {
        return $user->isStaff()
            && $user->id === $report->user_id
            && $report->status !== ExpenditureReport::VERIFIED;
    }
=======
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
}
