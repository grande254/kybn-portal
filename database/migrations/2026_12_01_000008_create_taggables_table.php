<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taggables', function (Blueprint $table): void {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->foreignId('tag_id')->constrained('tags')->cascadeOnDelete();
            $table->string('taggable_type');
            $table->unsignedBigInteger('taggable_id');

            $table->unique(
                ['tag_id', 'taggable_type', 'taggable_id'],
                'taggables_tag_taggable_unique'
            );
            $table->index(['taggable_type', 'taggable_id'], 'taggables_morph_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taggables');
    }
};
