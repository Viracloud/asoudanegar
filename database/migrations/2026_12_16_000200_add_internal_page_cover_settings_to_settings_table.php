<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            foreach (['fa', 'ps', 'en'] as $locale) {
                $table->text("products_heading_{$locale}")->nullable();
                $table->text("products_intro_{$locale}")->nullable();
            }

            foreach ([
                'activities_intro_visible', 'services_intro_visible',
                'products_intro_visible', 'contact_intro_visible',
            ] as $field) {
                $table->boolean($field)->default(true);
            }

            foreach ([
                'business_areas_cover_id', 'services_cover_id', 'products_cover_id', 'contact_cover_id',
            ] as $field) {
                $table->foreignId($field)->nullable()->constrained('media')->restrictOnDelete();
            }
        });
    }

    public function down(): void
    {
        throw new RuntimeException('Rolling back internal page cover settings could discard administrator content.');
    }
};
