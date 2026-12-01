<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table): void {
            $table->string('biodiversity_experience')->nullable();
            $table->json('volunteer_areas')->nullable();
            $table->timestamp('consented_at')->nullable();
            $table->string('privacy_version')->nullable();
        });
        Schema::table('organizations', function (Blueprint $table): void {
            $table->boolean('consent_given')->default(false);
            $table->timestamp('consented_at')->nullable();
            $table->string('privacy_version')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table): void {
            $table->dropColumn(['biodiversity_experience', 'volunteer_areas', 'consented_at', 'privacy_version']);
        });
        Schema::table('organizations', function (Blueprint $table): void {
            $table->dropColumn(['consent_given', 'consented_at', 'privacy_version']);
        });
    }
};
