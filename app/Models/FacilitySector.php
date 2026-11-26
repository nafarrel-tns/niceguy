<?php

namespace App\Models;

use App\Services\FinancialService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FacilitySector extends Model
{
    protected $fillable = ['sector_name', 'description', 'total_allocated_budget'];

    protected function casts(): array
    {
        return ['total_allocated_budget' => 'float'];
    }

    public function reports(): HasMany { return $this->hasMany(ExpenditureReport::class); }
    public function reviews(): HasMany { return $this->hasMany(FacilityReview::class); }

    /** Agregat hanya dari laporan VERIFIED dan ulasan APPROVED. */
    public function scopeWithStats(Builder $q): Builder
    {
        return $q->withSum(['reports as verified_total' => fn ($r) => $r->where('status', 'verified')], 'amount')
            ->withCount(['reports as verified_count' => fn ($r) => $r->where('status', 'verified')])
            ->withAvg(['reviews as avg_rating' => fn ($r) => $r->where('status', 'approved')], 'rating')
            ->withCount(['reviews as approved_count' => fn ($r) => $r->where('status', 'approved')]);
    }

    public function getVerifiedAttribute(): float
    {
        return (float) ($this->attributes['verified_total'] ?? 0);
    }

    public function getRemainingAttribute(): float
    {
        return (float) $this->total_allocated_budget - $this->verified;
    }

    public function getRealizationAttribute(): float
    {
        return FinancialService::pct($this->verified, (float) $this->total_allocated_budget);
    }

    public function getRatingAttribute(): ?float
    {
        $a = $this->attributes['avg_rating'] ?? null;
        return $a === null ? null : round((float) $a, 1);
    }
}
