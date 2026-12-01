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
