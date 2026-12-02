<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\MembershipCategory;
use App\Enums\MemberStatus;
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
        'education_level' => ['educationlevel', 'highesteducation', 'levelofeducation', 'highestlevelofeducation'],
        'biodiversity_experience' => ['biodiversityexperience', 'experienceinbiodiversity'],
        'preferred_communication' => ['preferredcommunication', 'preferredmethodofcommunication', 'communicationpreference'],
        'referral_source' => ['referralsource', 'howdidyouhearaboutus', 'howdidyouhearaboutkybn'],
        'motivation' => ['motivation', 'whydoyouwanttojoin', 'reasonforjoining'],
        'background' => ['background', 'tellusaboutyourbackground', 'briefbackground'],
        'volunteer_areas' => ['volunteerareas', 'areasofvolunteerinterest', 'areasinterestedinvolunteering'],
        'platforms_used' => ['platformsused', 'socialmediaplatforms', 'platformsusedmost'],
    ];

    public function handle(): int
    {
        $path = $this->argument('file');

        if (! is_file($path)) {
            $this->error('File not found: '.$path);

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
                    'education_level' => $this->value($data, 'education_level'),
                    'biodiversity_experience' => $this->value($data, 'biodiversity_experience'),
                    'preferred_communication' => $this->value($data, 'preferred_communication'),
                    'referral_source' => $this->value($data, 'referral_source'),
                    'motivation' => $this->value($data, 'motivation'),
                    'background' => $this->value($data, 'background'),
                    'volunteer_areas' => $this->listValue($this->value($data, 'volunteer_areas')),
                    'platforms_used' => $this->listValue($this->value($data, 'platforms_used')),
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
     * @param  array<string|int, string>  $headers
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
     * @param  array<int, string>  $headers
     * @param  array<string|int, mixed>  $row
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

    /** @return array<int, string> */
    private function listValue(?string $value): array
    {
        if (blank($value)) {
            return [];
        }

        $decoded = json_decode($value, true);
        if (is_array($decoded)) {
            return array_values(array_filter(array_map(
                static fn (mixed $item): string => is_scalar($item) ? trim((string) $item) : '',
                $decoded,
            )));
        }

        return array_values(array_filter(array_map('trim', preg_split('/[,;|]/', $value) ?: [])));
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
