<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacilityReview extends Model
{
    protected $fillable = ['facility_sector_id', 'rating', 'review_comment'];

    public function sector(): BelongsTo { return $this->belongsTo(FacilitySector::class, 'facility_sector_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function moderator(): BelongsTo { return $this->belongsTo(User::class, 'moderated_by'); }

    public function scopeApproved(Builder $q): Builder { return $q->where('status', 'approved'); }

    /** Privasi: nama depan + inisial belakang. */
    public function getDisplayNameAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->user?->name ?? 'Anonim'));
        $name = $parts[0];
        if (count($parts) > 1) {
            $name .= ' '.mb_strtoupper(mb_substr(end($parts), 0, 1)).'.';
        }
        return $name;
    }
}
