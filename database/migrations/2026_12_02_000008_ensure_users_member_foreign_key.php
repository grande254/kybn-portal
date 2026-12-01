<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! collect(Schema::getForeignKeys('users'))->contains(fn (array $key): bool => $key['columns'] === ['member_id'])) {
            Schema::table('users', function (Blueprint $table): void {
                $table->foreign('member_id')->references('id')->on('members')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropForeign(['member_id']);
        });
    }
};
