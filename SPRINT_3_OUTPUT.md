# Sprint 3 Output — Filament 4 Admin Panel & CSV Import

This file contains the complete content of every file created or modified in Sprint 3, grouped by path. The files on disk were generated from the code blocks below.

## `app/Enums/UserRole.php`

```php
<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case Coordinator = 'coordinator';
    case Viewer = 'viewer';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super admin',
            self::Admin => 'Admin',
            self::Coordinator => 'Coordinator',
            self::Viewer => 'Viewer',
        };
    }

    public function canAccessAdmin(): bool
    {
        return in_array($this, [self::SuperAdmin, self::Admin, self::Coordinator], true);
    }
}
```

## `app/Enums/MemberStatus.php`

```php
<?php

declare(strict_types=1);

namespace App\Enums;

enum MemberStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Waitlisted = 'waitlisted';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Approved => 'Approved',
            self::Rejected => 'Rejected',
            self::Waitlisted => 'Waitlisted',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Approved => 'success',
            self::Rejected => 'danger',
            self::Waitlisted => 'info',
        };
    }
}
```

## `app/Enums/MembershipCategory.php`

```php
<?php

declare(strict_types=1);

namespace App\Enums;

use Carbon\Carbon;
use InvalidArgumentException;

enum MembershipCategory: string
{
    case Junior = 'junior';
    case Youth = 'youth';
    case Kaya = 'kaya';

    public function label(): string
    {
        return match ($this) {
            self::Junior => 'Junior',
            self::Youth => 'Youth',
            self::Kaya => 'Kaya',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Junior => 'warning',
            self::Youth => 'success',
            self::Kaya => 'info',
        };
    }

    public static function forDate(string | Carbon $date): self
    {
        $age = ($date instanceof Carbon ? $date->copy() : Carbon::parse($date))->age;

        return match (true) {
            $age < 12 => throw new InvalidArgumentException('Minimum age is 12.'),
            $age < 18 => self::Junior,
            $age <= 35 => self::Youth,
            default => self::Kaya,
        };
    }
}
```

## `app/Enums/RegistrationSource.php`

```php
<?php

declare(strict_types=1);

namespace App\Enums;

enum RegistrationSource: string
{
    case PublicRegistration = 'public_registration';
    case GoogleFormImport = 'google_form_import';

    public function label(): string
    {
        return match ($this) {
            self::PublicRegistration => 'Public registration',
            self::GoogleFormImport => 'Google Form import',
        };
    }
}
```

## `app/Models/County.php`

```php
<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class County extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = ['name', 'slug'];

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }

    public function organizations(): HasMany
    {
        return $this->hasMany(Organization::class);
    }
}
```

## `app/Models/Activity.php`

```php
<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Activity extends Model
{
    /** @var array<int, string> */
    protected $fillable = ['event', 'properties', 'causer_type', 'causer_id'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['properties' => 'array'];
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function causer(): MorphTo
    {
        return $this->morphTo();
    }
}
```

## `app/Models/Member.php`

```php
<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\MemberStatus;
use App\Enums\MembershipCategory;
use App\Enums\RegistrationSource;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Member extends Model
{
    use HasFactory;
    use SoftDeletes;

    /** @var array<int, string> */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'date_of_birth',
        'gender',
        'affiliation_type',
        'affiliation_name',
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
        ];
    }

    public function county(): BelongsTo
    {
        return $this->belongsTo(County::class);
    }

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
```

## `app/Models/Organization.php`

```php
<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\MemberStatus;
use App\Enums\RegistrationSource;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Organization extends Model
{
    use HasFactory;
    use SoftDeletes;

    /** @var array<int, string> */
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
        ];
    }

    public function county(): BelongsTo
    {
        return $this->belongsTo(County::class);
    }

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
```

## `app/Models/User.php`

```php
<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use SensitiveParameter;

#[Fillable(['name', 'email', 'password', 'role', 'app_authentication_secret', 'app_authentication_recovery_codes'])]
#[Hidden(['password', 'remember_token', 'app_authentication_secret', 'app_authentication_recovery_codes'])]
class User extends Authenticatable implements FilamentUser, HasAppAuthentication, HasAppAuthenticationRecovery
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'app_authentication_recovery_codes' => 'array',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role?->canAccessAdmin() ?? false;
    }

    public function getAppAuthenticationSecret(): ?string
    {
        return $this->app_authentication_secret;
    }

    public function saveAppAuthenticationSecret(#[SensitiveParameter] ?string $secret): void
    {
        $this->forceFill(['app_authentication_secret' => $secret])->save();
    }

    public function getAppAuthenticationHolderName(): string
    {
        return $this->name;
    }

    /** @return ?array<string> */
    public function getAppAuthenticationRecoveryCodes(): ?array
    {
        return $this->app_authentication_recovery_codes;
    }

    /** @param ?array<string> $codes */
    public function saveAppAuthenticationRecoveryCodes(#[SensitiveParameter] ?array $codes): void
    {
        $this->forceFill(['app_authentication_recovery_codes' => $codes])->save();
    }
}
```

## `database/factories/UserFactory.php`

```php
<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role' => UserRole::Viewer,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function role(UserRole $role): static
    {
        return $this->state(fn (array $attributes) => ['role' => $role]);
    }

    public function withTwoFactor(): static
    {
        return $this->state(fn (array $attributes) => [
            'app_authentication_secret' => Str::random(32),
        ]);
    }
}
```

## `database/migrations/2026_12_02_000001_add_admin_fields_to_users_table.php`

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role')->default('viewer')->after('password');
            $table->text('app_authentication_secret')->nullable()->after('role');
            $table->json('app_authentication_recovery_codes')->nullable()->after('app_authentication_secret');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'role',
                'app_authentication_secret',
                'app_authentication_recovery_codes',
            ]);
        });
    }
};
```

## `database/migrations/2026_12_02_000002_create_counties_table.php`

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('counties', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique()->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('counties');
    }
};
```

## `database/migrations/2026_12_02_000003_create_members_table.php`

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table): void {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('gender')->nullable();
            $table->string('affiliation_type')->nullable();
            $table->string('affiliation_name')->nullable();
            $table->foreignId('county_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('consent_given')->default(false);
            $table->boolean('whatsapp_opt_in')->default(false);
            $table->string('guardian_name')->nullable();
            $table->string('guardian_phone')->nullable();
            $table->boolean('guardian_consent')->default(false);
            $table->string('membership_category')->nullable();
            $table->string('status')->default('pending')->index();
            $table->string('source')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('admin_notes')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
```

## `database/migrations/2026_12_02_000004_create_organizations_table.php`

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table): void {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->string('name')->unique();
            $table->unsignedInteger('year_established')->nullable();
            $table->unsignedInteger('active_member_count')->nullable();
            $table->string('focal_person_name')->nullable();
            $table->string('registration_number')->nullable();
            $table->string('email')->nullable()->index();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->foreignId('county_id')->nullable()->constrained()->nullOnDelete();
            $table->string('certificate_path')->nullable();
            $table->json('social_links')->nullable();
            $table->json('areas_of_activity')->nullable();
            $table->string('status')->default('pending')->index();
            $table->string('source')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('admin_notes')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
```

## `database/migrations/2026_12_02_000005_create_activity_log_table.php`

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_log', function (Blueprint $table): void {
            $table->id();
            $table->morphs('subject');
            $table->string('event');
            $table->json('properties')->nullable();
            $table->nullableMorphs('causer');
            $table->timestamps();

            $table->index(['subject_type', 'subject_id', 'event']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_log');
    }
};
```

## `app/Policies/MemberPolicy.php`

```php
<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Member;
use App\Models\User;

class MemberPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role?->canAccessAdmin() ?? false;
    }

    public function view(User $user, Member $member): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Member $member): bool
    {
        return $this->viewAny($user);
    }

    public function approve(User $user, Member $member): bool
    {
        return $this->viewAny($user);
    }

    public function reject(User $user, Member $member): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function delete(User $user, Member $member): bool
    {
        return false;
    }

    public function restore(User $user, Member $member): bool
    {
        return false;
    }

    public function forceDelete(User $user, Member $member): bool
    {
        return false;
    }
}
```

## `app/Policies/OrganizationPolicy.php`

```php
<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Organization;
use App\Models\User;

class OrganizationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role?->canAccessAdmin() ?? false;
    }

    public function view(User $user, Organization $organization): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Organization $organization): bool
    {
        return $this->viewAny($user);
    }

    public function approve(User $user, Organization $organization): bool
    {
        return $this->viewAny($user);
    }

    public function reject(User $user, Organization $organization): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function delete(User $user, Organization $organization): bool
    {
        return false;
    }

    public function restore(User $user, Organization $organization): bool
    {
        return false;
    }

    public function forceDelete(User $user, Organization $organization): bool
    {
        return false;
    }
}
```

## `app/Policies/UserPolicy.php`

```php
<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === UserRole::SuperAdmin ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, User $target): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, User $target): bool
    {
        return false;
    }

    public function delete(User $user, User $target): bool
    {
        return false;
    }

    public function restore(User $user, User $target): bool
    {
        return false;
    }

    public function forceDelete(User $user, User $target): bool
    {
        return false;
    }
}
```

## `bootstrap/providers.php`

```php
<?php

use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,
];
```

## `app/Providers/Filament/AdminPanelProvider.php`

```php
<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('admin')
            ->path('admin')
            ->login()
            ->colors([
                'primary' => Color::hex('#4CAF50'),
            ])
            ->multiFactorAuthentication([
                AppAuthentication::make(),
            ], isRequired: true)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                ValidateCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
```

## `app/Filament/Resources/MemberResource.php`

```php
<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Enums\MemberStatus;
use App\Enums\MembershipCategory;
use App\Filament\Resources\MemberResource\Pages\EditMember;
use App\Filament\Resources\MemberResource\Pages\ListMembers;
use App\Filament\Resources\MemberResource\Pages\ViewMember;
use App\Models\County;
use App\Models\Member;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use pxlrbt\FilamentExcel\Actions\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class MemberResource extends Resource
{
    protected static ?string $model = Member::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identity')->schema([
                TextInput::make('name')->label('Full name')->disabled(),
                TextInput::make('email')->disabled(),
                TextInput::make('phone')->disabled(),
                DatePicker::make('date_of_birth')->disabled(),
                Select::make('county_id')->relationship('county', 'name')->disabled(),
                TextInput::make('gender')->disabled(),
            ]),
            Section::make('Registration')->schema([
                TextInput::make('affiliation_type')->disabled(),
                TextInput::make('affiliation_name')->disabled(),
                TextInput::make('membership_category')->disabled(),
                TextInput::make('status')->disabled(),
                TextInput::make('source')->disabled(),
                TextInput::make('whatsapp_opt_in')
                    ->label('WhatsApp opt-in')
                    ->formatStateUsing(fn ($state): string => $state ? 'Yes' : 'No')
                    ->disabled(),
            ]),
            Section::make('Administration')->schema([
                Textarea::make('admin_notes')->label('Admin notes')->rows(4),
                TextInput::make('rejection_reason')->disabled(),
            ]),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identity')->schema([
                TextEntry::make('name')->label('Full name'),
                TextEntry::make('email'),
                TextEntry::make('phone'),
                TextEntry::make('date_of_birth')->date('d M Y'),
                TextEntry::make('county.name')->label('County'),
                TextEntry::make('gender'),
            ]),
            Section::make('Registration')->schema([
                TextEntry::make('affiliation_type'),
                TextEntry::make('affiliation_name'),
                TextEntry::make('membership_category')->badge(),
                TextEntry::make('status')->badge(),
                TextEntry::make('source'),
                TextEntry::make('whatsapp_opt_in')->label('WhatsApp opt-in'),
                TextEntry::make('consent_given')->label('Consent given'),
                TextEntry::make('admin_notes')->label('Admin notes'),
                TextEntry::make('rejection_reason'),
            ]),
            Section::make('Activity log')->schema([
                RepeatableEntry::make('activities')
                    ->label('')
                    ->schema([
                        TextEntry::make('created_at')->dateTime('d M Y H:i'),
                        TextEntry::make('event'),
                        TextEntry::make('properties.status')->label('Status'),
                        TextEntry::make('properties.reason')->label('Reason'),
                    ])
                    ->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ulid')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('name')
                    ->label('Full name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('county.name')
                    ->label('County')
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderBy(
                        County::select('name')->whereColumn('counties.id', 'members.county_id'),
                        $direction,
                    )),
                TextColumn::make('membership_category')
                    ->badge()
                    ->color(fn (?MembershipCategory $state): ?string => $state?->color()),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (?MemberStatus $state): ?string => $state?->color()),
                TextColumn::make('created_at')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(collect(MemberStatus::cases())->mapWithKeys(
                        fn (MemberStatus $status): array => [$status->value => $status->label()],
                    )->all())
                    ->default(MemberStatus::Pending->value),
                SelectFilter::make('county_id')
                    ->label('County')
                    ->options(fn (): array => County::orderBy('name')->pluck('name', 'id')->all())
                    ->searchable()
                    ->preload(),
                SelectFilter::make('membership_category')
                    ->options(collect(MembershipCategory::cases())->mapWithKeys(
                        fn (MembershipCategory $category): array => [$category->value => $category->label()],
                    )->all()),
                Filter::make('created_at')
                    ->label('Registered between')
                    ->form([
                        DatePicker::make('from')->label('From'),
                        DatePicker::make('until')->label('Until'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['from'] ?? null, fn (Builder $q, $value): Builder => $q->whereDate('created_at', '>=', $value))
                        ->when($data['until'] ?? null, fn (Builder $q, $value): Builder => $q->whereDate('created_at', '<=', $value))),
                TernaryFilter::make('whatsapp_opt_in')
                    ->label('WhatsApp opt-in')
                    ->trueLabel('Opted in')
                    ->falseLabel('Not opted in'),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->authorize('approve')
                    ->hidden(fn (Member $record): bool => $record->status === MemberStatus::Approved)
                    ->action(fn (Member $record): null => tap($record)->approve(auth()->id())),
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->authorize('reject')
                    ->schema([
                        Textarea::make('rejection_reason')
                            ->label('Reason')
                            ->required()
                            ->maxLength(1000),
                    ])
                    ->modalSubmitActionLabel('Reject')
                    ->hidden(fn (Member $record): bool => $record->status === MemberStatus::Rejected)
                    ->action(fn (Member $record, array $data): null => tap($record)->reject($data['rejection_reason'], auth()->id())),
            ])
            ->toolbarActions([
                ExportAction::make()
                    ->label('Export to XLSX')
                    ->exports([
                        ExcelExport::make('members')
                            ->fromTable()
                            ->withFilename('members-'.now()->format('Y-m-d').'.xlsx'),
                    ]),
            ])
            ->bulkActions([
                BulkAction::make('approve_selected')
                    ->label('Approve Selected')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->authorize('approve')
                    ->action(function (Collection $records): void {
                        $records->each(fn (Member $record): null => tap($record)->approve(auth()->id()));
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }

    /** @return array<string, mixed> */
    public static function getPages(): array
    {
        return [
            'index' => ListMembers::route('/'),
            'view' => ViewMember::route('/{record}'),
            'edit' => EditMember::route('/{record}/edit'),
        ];
    }
}
```

## `app/Filament/Resources/MemberResource/Pages/ListMembers.php`

```php
<?php

declare(strict_types=1);

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Resources\MemberResource;
use Filament\Resources\Pages\ListRecords;

class ListMembers extends ListRecords
{
    protected static string $resource = MemberResource::class;
}
```

## `app/Filament/Resources/MemberResource/Pages/ViewMember.php`

```php
<?php

declare(strict_types=1);

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Resources\MemberResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMember extends ViewRecord
{
    protected static string $resource = MemberResource::class;

    /** @return array<mixed> */
    protected function getHeaderActions(): array
    {
        return [EditAction::make()];
    }
}
```

## `app/Filament/Resources/MemberResource/Pages/EditMember.php`

```php
<?php

declare(strict_types=1);

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Resources\MemberResource;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditMember extends EditRecord
{
    protected static string $resource = MemberResource::class;

    /** @return array<mixed> */
    protected function getHeaderActions(): array
    {
        return [ViewAction::make()];
    }
}
```

## `app/Filament/Resources/OrganizationResource.php`

```php
<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Enums\MemberStatus;
use App\Filament\Resources\OrganizationResource\Pages\EditOrganization;
use App\Filament\Resources\OrganizationResource\Pages\ListOrganizations;
use App\Filament\Resources\OrganizationResource\Pages\ViewOrganization;
use App\Models\County;
use App\Models\Organization;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use pxlrbt\FilamentExcel\Actions\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class OrganizationResource extends Resource
{
    protected static ?string $model = Organization::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Organization')->schema([
                TextInput::make('name')->disabled(),
                TextInput::make('email')->disabled(),
                TextInput::make('phone')->disabled(),
                TextInput::make('registration_number')->disabled(),
                Select::make('county_id')->relationship('county', 'name')->disabled(),
                TextInput::make('year_established')->disabled(),
                TextInput::make('active_member_count')->disabled(),
                TextInput::make('focal_person_name')->disabled(),
                TextInput::make('status')->disabled(),
                TextInput::make('source')->disabled(),
            ]),
            Section::make('Administration')->schema([
                Textarea::make('admin_notes')->label('Admin notes')->rows(4),
                TextInput::make('rejection_reason')->disabled(),
            ]),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Organization')->schema([
                TextEntry::make('name'),
                TextEntry::make('email'),
                TextEntry::make('phone'),
                TextEntry::make('registration_number'),
                TextEntry::make('county.name')->label('County'),
                TextEntry::make('year_established'),
                TextEntry::make('active_member_count'),
                TextEntry::make('focal_person_name'),
                TextEntry::make('status')->badge(),
                TextEntry::make('source'),
                TextEntry::make('admin_notes')->label('Admin notes'),
                TextEntry::make('rejection_reason'),
            ]),
            Section::make('Activity log')->schema([
                RepeatableEntry::make('activities')
                    ->label('')
                    ->schema([
                        TextEntry::make('created_at')->dateTime('d M Y H:i'),
                        TextEntry::make('event'),
                        TextEntry::make('properties.status')->label('Status'),
                        TextEntry::make('properties.reason')->label('Reason'),
                    ])
                    ->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('county.name')->label('County')->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (?MemberStatus $state): ?string => $state?->color()),
                TextColumn::make('created_at')->date('d M Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(collect(MemberStatus::cases())->mapWithKeys(
                        fn (MemberStatus $status): array => [$status->value => $status->label()],
                    )->all())
                    ->default(MemberStatus::Pending->value),
                SelectFilter::make('county_id')
                    ->label('County')
                    ->options(fn (): array => County::orderBy('name')->pluck('name', 'id')->all())
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->authorize('approve')
                    ->hidden(fn (Organization $record): bool => $record->status === MemberStatus::Approved)
                    ->action(fn (Organization $record): null => tap($record)->approve(auth()->id())),
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->authorize('reject')
                    ->schema([
                        Textarea::make('rejection_reason')
                            ->label('Reason')
                            ->required()
                            ->maxLength(1000),
                    ])
                    ->modalSubmitActionLabel('Reject')
                    ->hidden(fn (Organization $record): bool => $record->status === MemberStatus::Rejected)
                    ->action(fn (Organization $record, array $data): null => tap($record)->reject($data['rejection_reason'], auth()->id())),
            ])
            ->toolbarActions([
                ExportAction::make()
                    ->label('Export to XLSX')
                    ->exports([
                        ExcelExport::make('organizations')
                            ->fromTable()
                            ->withFilename('organizations-'.now()->format('Y-m-d').'.xlsx'),
                    ]),
            ])
            ->bulkActions([
                BulkAction::make('approve_selected')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->authorize('approve')
                    ->action(function (Collection $records): void {
                        $records->each(fn (Organization $record): null => tap($record)->approve(auth()->id()));
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }

    /** @return array<string, mixed> */
    public static function getPages(): array
    {
        return [
            'index' => ListOrganizations::route('/'),
            'view' => ViewOrganization::route('/{record}'),
            'edit' => EditOrganization::route('/{record}/edit'),
        ];
    }
}
```

## `app/Filament/Resources/OrganizationResource/Pages/ListOrganizations.php`

```php
<?php

declare(strict_types=1);

namespace App\Filament\Resources\OrganizationResource\Pages;

use App\Filament\Resources\OrganizationResource;
use Filament\Resources\Pages\ListRecords;

class ListOrganizations extends ListRecords
{
    protected static string $resource = OrganizationResource::class;
}
```

## `app/Filament/Resources/OrganizationResource/Pages/ViewOrganization.php`

```php
<?php

declare(strict_types=1);

namespace App\Filament\Resources\OrganizationResource\Pages;

use App\Filament\Resources\OrganizationResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewOrganization extends ViewRecord
{
    protected static string $resource = OrganizationResource::class;

    /** @return array<mixed> */
    protected function getHeaderActions(): array
    {
        return [EditAction::make()];
    }
}
```

## `app/Filament/Resources/OrganizationResource/Pages/EditOrganization.php`

```php
<?php

declare(strict_types=1);

namespace App\Filament\Resources\OrganizationResource\Pages;

use App\Filament\Resources\OrganizationResource;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditOrganization extends EditRecord
{
    protected static string $resource = OrganizationResource::class;

    /** @return array<mixed> */
    protected function getHeaderActions(): array
    {
        return [ViewAction::make()];
    }
}
```

## `app/Filament/Widgets/RegistrationStatsOverview.php`

```php
<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Enums\MemberStatus;
use App\Models\Member;
use App\Models\Organization;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RegistrationStatsOverview extends BaseWidget
{
    /** @return array<int, Stat> */
    protected function getStats(): array
    {
        return [
            Stat::make('Total Members', Member::query()->count()),
            Stat::make('Pending Members', Member::query()->where('status', MemberStatus::Pending)->count()),
            Stat::make('Total Orgs', Organization::query()->count()),
            Stat::make('Pending Orgs', Organization::query()->where('status', MemberStatus::Pending)->count()),
        ];
    }
}
```

## `app/Filament/Widgets/RegistrationsChart.php`

```php
<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Member;
use App\Models\Organization;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class RegistrationsChart extends ChartWidget
{
    protected ?string $heading = 'Registrations (last 30 days)';

    protected function getType(): string
    {
        return 'line';
    }

    /** @return array<string, mixed> */
    protected function getData(): array
    {
        $start = now()->subDays(29)->startOfDay();
        $days = collect(range(0, 29))
            ->map(fn (int $offset): string => $start->copy()->addDays($offset)->toDateString());

        $members = Member::query()
            ->where('created_at', '>=', $start)
            ->selectRaw('date(created_at) as day, count(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $organizations = Organization::query()
            ->where('created_at', '>=', $start)
            ->selectRaw('date(created_at) as day, count(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        return [
            'labels' => $days->map(fn (string $day): string => Carbon::parse($day)->format('d M'))->all(),
            'datasets' => [
                [
                    'label' => 'Members',
                    'data' => $days->map(fn (string $day): int => (int) ($members->get($day) ?? 0))->all(),
                    'borderColor' => '#4CAF50',
                    'backgroundColor' => 'rgba(76, 175, 80, 0.2)',
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Organizations',
                    'data' => $days->map(fn (string $day): int => (int) ($organizations->get($day) ?? 0))->all(),
                    'borderColor' => '#0277BD',
                    'backgroundColor' => 'rgba(2, 119, 189, 0.2)',
                    'tension' => 0.3,
                ],
            ],
        ];
    }
}
```

## `app/Filament/Widgets/CountyBreakdownTable.php`

```php
<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\County;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class CountyBreakdownTable extends BaseWidget
{
    public function table(Table $table): Table
    {
        return $table
            ->heading('Registrations by county')
            ->query(
                County::query()
                    ->select('counties.*')
                    ->selectRaw('(
                        (SELECT COUNT(*) FROM members WHERE members.county_id = counties.id AND members.deleted_at IS NULL) +
                        (SELECT COUNT(*) FROM organizations WHERE organizations.county_id = counties.id AND organizations.deleted_at IS NULL)
                    ) as total')
                    ->orderByDesc('total'),
            )
            ->columns([
                TextColumn::make('name')->label('County')->searchable()->sortable(),
                TextColumn::make('total')->label('Registrations')->sortable(),
            ])
            ->defaultSort('total', 'desc')
            ->paginated(false);
    }
}
```

## `app/Console/Commands/ImportGoogleFormData.php`

```php
<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\MemberStatus;
use App\Enums\MembershipCategory;
use App\Enums\RegistrationSource;
use App\Models\County;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use League\Csv\Reader;
use Throwable;

class ImportGoogleFormData extends Command
{
    /** @var string */
    protected $signature = 'kyb:import-google-form {file}';

    /** @var string */
    protected $description = 'Import member registrations exported from Google Forms.';

    /** @var array<string, array<int, string>> */
    private const HEADERS = [
        'name' => ['name', 'fullname', 'full_name'],
        'email' => ['email', 'emailaddress', 'email_address'],
        'phone' => ['phone', 'phonenumber', 'phone_number', 'mobile', 'mobilenumber'],
        'date_of_birth' => ['dateofbirth', 'date_of_birth', 'dob', 'birthdate', 'birth_date'],
        'county' => ['county', 'countyofresidence', 'county_of_residence'],
        'gender' => ['gender', 'sex'],
    ];

    public function handle(): int
    {
        $path = $this->argument('file');

        if (! is_string($path) || ! is_file($path)) {
            $this->error('File not found: '.(is_string($path) ? $path : 'unknown'));

            return self::FAILURE;
        }

        $reader = Reader::createFromPath($path, 'r');
        $reader->setHeaderOffset(0);

        $headers = $this->normalizeHeaders($reader->getHeader());
        $counties = County::query()
            ->get()
            ->mapWithKeys(fn (County $county): array => [$this->normalizeCounty($county->name) => $county->id])
            ->all();

        $imported = 0;
        $duplicates = 0;
        $failures = [];

        foreach ($reader->getRecords() as $line => $row) {
            $data = $this->mapRow($headers, $row);
            $name = $this->value($data, 'name');
            $email = $this->value($data, 'email');
            $countyName = $this->value($data, 'county');

            if (blank($name) || blank($email)) {
                $failures[] = "Row {$line}: missing name or email";
                Log::warning('KYBN import failed', ['row' => $line, 'reason' => 'missing name or email']);

                continue;
            }

            if (Member::query()
                ->whereRaw('lower(email) = ?', [Str::lower($email)])
                ->exists()) {
                $duplicates++;

                continue;
            }

            $countyId = $counties[$this->normalizeCounty($countyName ?? '')] ?? null;

            if ($countyId === null) {
                $reason = "unmatched county '".($countyName ?? '')."'";
                $failures[] = "Row {$line}: {$reason}";
                Log::warning('KYBN import failed', ['row' => $line, 'reason' => $reason]);

                continue;
            }

            try {
                $dob = Carbon::parse($this->value($data, 'date_of_birth') ?? '')->toDateString();
                $category = MembershipCategory::forDate($dob);
            } catch (Throwable $exception) {
                $reason = 'invalid or underage date of birth';
                $failures[] = "Row {$line}: {$reason}";
                Log::warning('KYBN import failed', [
                    'row' => $line,
                    'reason' => $reason,
                    'exception' => $exception->getMessage(),
                ]);

                continue;
            }

            try {
                Member::query()->create([
                    'name' => $name,
                    'email' => $email,
                    'phone' => $this->value($data, 'phone'),
                    'date_of_birth' => $dob,
                    'gender' => $this->value($data, 'gender'),
                    'county_id' => $countyId,
                    'membership_category' => $category,
                    'consent_given' => true,
                    'status' => MemberStatus::Approved,
                    'source' => RegistrationSource::GoogleFormImport,
                    'approved_at' => now(),
                ]);

                $imported++;
            } catch (Throwable $exception) {
                $reason = 'save failed: '.$exception->getMessage();
                $failures[] = "Row {$line}: {$reason}";
                report($exception);
            }
        }

        $this->info('Imported: '.$imported);
        $this->warn('Skipped (duplicates): '.$duplicates);
        $this->warn('Failed: '.count($failures));

        foreach ($failures as $failure) {
            $this->error('Failed (Reason) '.$failure);
        }

        return self::SUCCESS;
    }

    /**
     * @param array<string|int, string> $headers
     * @return array<int, string>
     */
    private function normalizeHeaders(array $headers): array
    {
        return array_map(
            fn (string $header): string => (string) Str::of($header)
                ->lower()
                ->replaceMatches('/[^a-z0-9]+/', '')
                ->toString(),
            array_values($headers),
        );
    }

    /**
     * @param array<int, string> $headers
     * @param array<string|int, mixed> $row
     * @return array<string, string>
     */
    private function mapRow(array $headers, array $row): array
    {
        $mapped = [];

        foreach (array_values($row) as $index => $value) {
            $key = $headers[$index] ?? '';

            if ($key !== '') {
                $mapped[$key] = is_scalar($value) ? (string) $value : '';
            }
        }

        return $mapped;
    }

    /** @param array<string, string> $data */
    private function value(array $data, string $key): ?string
    {
        foreach (self::HEADERS[$key] as $alias) {
            if (array_key_exists($alias, $data) && trim($data[$alias]) !== '') {
                return trim($data[$alias]);
            }
        }

        return null;
    }

    private function normalizeCounty(?string $name): string
    {
        return (string) Str::of($name ?? '')
            ->lower()
            ->replace('county', '')
            ->squish()
            ->toString();
    }
}
```

## `tests/Feature/Admin/MemberResourceTest.php`

```php
<?php

use App\Enums\MemberStatus;
use App\Enums\UserRole;
use App\Filament\Resources\MemberResource;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;

uses(RefreshDatabase::class);

function adminUser(UserRole $role): User
{
    return User::factory()->role($role)->withTwoFactor()->create();
}

function pendingMember(): Member
{
    return Member::query()->create([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'date_of_birth' => now()->subYears(25)->toDateString(),
        'status' => MemberStatus::Pending,
    ]);
}

it('denies unauthorized users access to the admin panel and member list', function () {
    $viewer = adminUser(UserRole::Viewer);

    $this->actingAs($viewer)->get('/admin')->assertRedirect();
    $this->actingAs($viewer)->get('/admin/members')->assertForbidden();
});

it('allows a super admin to see the member list', function () {
    $member = pendingMember();
    $superAdmin = adminUser(UserRole::SuperAdmin);

    $this->actingAs($superAdmin)
        ->get(MemberResource::getUrl('index'))
        ->assertOk()
        ->assertSee($member->name);
});

it('lets a coordinator approve a pending member through the policy-backed action logic', function () {
    $coordinator = adminUser(UserRole::Coordinator);
    $member = pendingMember();

    Gate::forUser($coordinator)->authorize('approve', $member);
    $member->approve($coordinator->id);

    expect($member->fresh()->status)->toBe(MemberStatus::Approved)
        ->and($member->activities()->where('event', 'member.approved')->exists())->toBeTrue();
});

it('does not let a coordinator access the user resource', function () {
    $coordinator = adminUser(UserRole::Coordinator);

    expect(Gate::forUser($coordinator)->denies('viewAny', User::class))->toBeTrue();

    $this->actingAs($coordinator)->get('/admin/users')->assertNotFound();
});
```

## `tests/Feature/Admin/ImportCommandTest.php`

```php
<?php

use App\Enums\MemberStatus;
use App\Enums\MembershipCategory;
use App\Enums\RegistrationSource;
use App\Models\County;
use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

it('imports valid rows, skips duplicates and logs county failures', function () {
    County::query()->create(['name' => 'Nairobi', 'slug' => 'nairobi']);

    $path = sys_get_temp_dir().'/kybn-google-form-'.Str::uuid().'.csv';

    File::put($path, implode(PHP_EOL, [
        'Name,Email Address,Phone,Date of Birth,County,Gender',
        'Jane Doe,jane@example.com,+254712345678,1998-05-10,Nairobi County,female',
        'Duplicate Jane,jane@example.com,+254712345679,1999-05-10,Nairobi,female',
        'Invalid County,invalid@example.com,+254712345680,1997-05-10,Atlantis,female',
        '',
    ]));

    try {
        $this->artisan('kyb:import-google-form', ['file' => $path])
            ->expectsOutputToContain('Imported: 1')
            ->expectsOutputToContain('Skipped (duplicates): 1')
            ->expectsOutputToContain('Failed: 1')
            ->expectsOutputToContain("unmatched county 'Atlantis'")
            ->assertSuccessful();
    } finally {
        File::delete($path);
    }

    expect(Member::query()->count())->toBe(1);

    $member = Member::query()->firstOrFail();

    expect($member->name)->toBe('Jane Doe')
        ->and($member->status)->toBe(MemberStatus::Approved)
        ->and($member->source)->toBe(RegistrationSource::GoogleFormImport)
        ->and($member->membership_category)->toBe(MembershipCategory::Youth)
        ->and($member->county->name)->toBe('Nairobi');
});
```
