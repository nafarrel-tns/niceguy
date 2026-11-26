<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpenditureReport extends Model
{
    public const PENDING = 'pending';
    public const VERIFIED = 'verified';
    public const REJECTED = 'rejected';

    // status / user_id / verified_* TIDAK mass-assignable.
    protected $fillable = ['facility_sector_id', 'title', 'vendor_name', 'amount', 'receipt_document'];

    protected function casts(): array
    {
        return ['amount' => 'float', 'verified_at' => 'datetime'];
    }

    public function sector(): BelongsTo { return $this->belongsTo(FacilitySector::class, 'facility_sector_id'); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function verifier(): BelongsTo { return $this->belongsTo(User::class, 'verified_by'); }

    public function scopeVerified(Builder $q): Builder { return $q->where('status', self::VERIFIED); }

    public function getReferenceAttribute(): string
    {
        return 'FF-'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function hasDocument(): bool { return filled($this->receipt_document); }

    public function docExtension(): ?string
    {
        return $this->hasDocument() ? strtolower(pathinfo($this->receipt_document, PATHINFO_EXTENSION)) : null;
    }

    public function isImage(): bool { return in_array($this->docExtension(), ['jpg', 'jpeg', 'png'], true); }
    public function isPdf(): bool { return $this->docExtension() === 'pdf'; }

    /** Data aman untuk drawer publik (tanpa path penyimpanan). */
    public function publicPayload(): array
    {
        return [
            'id' => $this->id,
            'ref' => $this->reference,
            'title' => $this->title,
            'vendor' => $this->vendor_name,
            'sector' => $this->sector?->sector_name,
            'amount' => \App\Support\Fmt::rupiah($this->amount),
            'date' => \App\Support\Fmt::date($this->verified_at),
            'verifier' => $this->verifier?->name,
            'url' => route('laporan.show', $this),
            'doc' => $this->hasDocument() ? route('laporan.dokumen', $this) : null,
            'image' => $this->isImage(),
        ];
    }
}
