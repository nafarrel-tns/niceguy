<?php

namespace App\Policies;

use App\Models\FacilityReview;
use App\Models\User;

class FacilityReviewPolicy
{
    public function view(User $user, FacilityReview $review): bool
    {
        return $user->isAdmin() || $user->id === $review->user_id;
    }
}
