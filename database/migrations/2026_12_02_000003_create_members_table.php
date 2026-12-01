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
