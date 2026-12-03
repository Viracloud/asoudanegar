<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->engine('InnoDB');
            $table->id();
            $table->string('path')->unique();
            $table->string('original_name');
            $table->string('mime_type', 32);
            $table->unsignedInteger('byte_size');
            $table->unsignedSmallInteger('width');
            $table->unsignedSmallInteger('height');
            foreach (['fa', 'ps', 'en'] as $locale) {
                $table->string("alt_{$locale}")->nullable();
            }
            $table->string('source')->nullable();
            $table->string('license')->nullable();
            $table->unsignedTinyInteger('focal_x')->default(50);
            $table->unsignedTinyInteger('focal_y')->default(50);
            $table->timestamp('deletion_started_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
