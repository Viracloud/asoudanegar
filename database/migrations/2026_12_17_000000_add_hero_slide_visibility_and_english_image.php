<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            $table->boolean('subtitle_visible')->default(true);
            $table->boolean('description_visible')->default(true);
            $table->foreignId('english_image_id')->nullable()->constrained('media')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        throw new RuntimeException('Rolling back the hero presentation settings could discard administrator choices.');
    }
};
