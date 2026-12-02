<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table): void {
            $table->string('education_level')->nullable();
            $table->string('preferred_communication')->nullable();
            $table->string('referral_source')->nullable();
            $table->text('motivation')->nullable();
            $table->text('background')->nullable();
            $table->json('platforms_used')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table): void {
            $table->dropColumn([
                'education_level',
                'preferred_communication',
                'referral_source',
                'motivation',
                'background',
                'platforms_used',
            ]);
        });
    }
};
