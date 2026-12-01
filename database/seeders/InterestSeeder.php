<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Interest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class InterestSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Conservation',
            'Research',
            'Advocacy',
            'Education',
        ] as $name) {
            Interest::firstOrCreate(['name' => $name], ['slug' => Str::slug($name)]);
        }
    }
}
