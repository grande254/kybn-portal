<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\MembershipCategory;
use App\Enums\MemberStatus;
use App\Enums\RegistrationSource;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Member extends Model
{
    /** @use HasFactory<Factory<static>> */
    use HasFactory;

    use Notifiable;
    use SoftDeletes;

    /** @var list<string> */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'date_of_birth',
        'gender',
        'affiliation_type',
        'affiliation_name',
        'biodiversity_experience',
        'education_level',
        'preferred_communication',
        'referral_source',
        'motivation',
        'background',
        'volunteer_areas',
        'platforms_used',
        'county_id',
        'consent_given',
        'whatsapp_opt_in',
        'guardian_name',
        'guardian_phone',
        'guardian_consent',
        'membership_category',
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
        static::creating(function (Member $member): void {
            $member->ulid ??= (string) Str::ulid();
        });
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'consent_given' => 'boolean',
            'whatsapp_opt_in' => 'boolean',
            'guardian_consent' => 'boolean',
            'membership_category' => MembershipCategory::class,
            'status' => MemberStatus::class,
            'source' => RegistrationSource::class,
            'approved_at' => 'datetime',
            'consented_at' => 'datetime',
            'volunteer_areas' => 'array',
            'platforms_used' => 'array',
        ];
    }

    /** @return BelongsTo<County, $this> */
    public function county(): BelongsTo
    {
        return $this->belongsTo(County::class);
    }

    /** @return BelongsToMany<Interest, $this> */
    public function interests(): BelongsToMany
    {
        return $this->belongsToMany(Interest::class, 'member_interest');
    }

    /** @return MorphMany<Activity, $this> */
    public function activities(): MorphMany
    {
        return $this->morphMany(Activity::class, 'subject')->latest();
    }

    public function computeCategory(): MembershipCategory
    {
        return MembershipCategory::forDate($this->date_of_birth);
    }

    public function approve(?int $approverId = null): void
    {
        $this->status = MemberStatus::Approved;
        $this->approved_by = $approverId ?? auth()->id();
        $this->approved_at = now();
        $this->rejection_reason = null;
        $this->save();

        $this->logActivity('member.approved', $approverId ?? auth()->id());
    }

    public function reject(string $reason, ?int $approverId = null): void
    {
        $this->status = MemberStatus::Rejected;
        $this->approved_by = $approverId ?? auth()->id();
        $this->approved_at = now();
        $this->rejection_reason = $reason;
        $this->save();

        $this->logActivity('member.rejected', $approverId ?? auth()->id(), ['reason' => $reason]);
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
