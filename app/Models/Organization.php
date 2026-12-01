<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\MemberStatus;
use App\Enums\RegistrationSource;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Organization extends Model
{
    /** @use HasFactory<Factory<static>> */
    use HasFactory;

    use Notifiable;
    use SoftDeletes;

    /** @var list<string> */
    protected $fillable = [
        'name',
        'year_established',
        'active_member_count',
        'focal_person_name',
        'registration_number',
        'email',
        'phone',
        'address',
        'county_id',
        'certificate_path',
        'social_links',
        'areas_of_activity',
        'status',
        'source',
        'rejection_reason',
        'admin_notes',
        'approved_by',
        'approved_at',
    ];

    /** @var array<string, mixed> */
    protected $attributes = ['status' => MemberStatus::Pending->value];

    protected static function booted(): void
    {
        static::creating(function (Organization $organization): void {
            $organization->ulid ??= (string) Str::ulid();
        });
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'year_established' => 'integer',
            'active_member_count' => 'integer',
            'social_links' => 'array',
            'areas_of_activity' => 'array',
            'status' => MemberStatus::class,
            'source' => RegistrationSource::class,
            'approved_at' => 'datetime',
            'consented_at' => 'datetime',
            'consent_given' => 'boolean',
        ];
    }

    /** @return BelongsTo<County, $this> */
    public function county(): BelongsTo
    {
        return $this->belongsTo(County::class);
    }

    /** @return MorphMany<Activity, $this> */
    public function activities(): MorphMany
    {
        return $this->morphMany(Activity::class, 'subject')->latest();
    }

    public function approve(?int $approverId = null): void
    {
        $this->status = MemberStatus::Approved;
        $this->approved_by = $approverId ?? auth()->id();
        $this->approved_at = now();
        $this->rejection_reason = null;
        $this->save();

        $this->logActivity('organization.approved', $approverId ?? auth()->id());
    }

    public function reject(string $reason, ?int $approverId = null): void
    {
        $this->status = MemberStatus::Rejected;
        $this->approved_by = $approverId ?? auth()->id();
        $this->approved_at = now();
        $this->rejection_reason = $reason;
        $this->save();

        $this->logActivity('organization.rejected', $approverId ?? auth()->id(), ['reason' => $reason]);
    }

    /** @param array<string, mixed> $properties */
    private function logActivity(string $event, ?int $approverId, array $properties = []): void
    {
        $this->activities()->create([
            'event' => $event,
            'properties' => [...$properties, 'status' => $this->status->value],
            'causer_type' => $approverId !== null ? User::class : null,
            'causer_id' => $approverId,
        ]);
    }
}
