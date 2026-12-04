<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('settings', 'quality_visible')) {
            Schema::table('settings', fn (Blueprint $table) => $table->boolean('quality_visible')->default(false));
        }

        foreach (['fa', 'ps', 'en'] as $locale) {
            foreach (['heading', 'intro'] as $field) {
                $column = 'quality_'.$field.'_'.$locale;
                if (! Schema::hasColumn('settings', $column)) {
                    Schema::table('settings', fn (Blueprint $table) => $table->text($column)->nullable());
                } elseif (Schema::getColumnType('settings', $column) === 'varchar') {
                    Schema::table('settings', fn (Blueprint $table) => $table->text($column)->nullable()->change());
                }
            }
        }

        Schema::create('quality_commitments', function (Blueprint $table) {
            $table->id();
            foreach (['fa', 'ps', 'en'] as $locale) {
                $table->string('title_'.$locale, 160)->nullable();
                $table->text('description_'.$locale)->nullable();
            }
            $table->foreignId('image_id')->nullable()->constrained('media')->restrictOnDelete();
            $table->boolean('is_certificate')->default(false);
            $table->boolean('certificate_approved')->default(false);
            $table->text('certificate_evidence')->nullable();
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('display_order')->default(0);
            $table->timestamps();
            $table->index(['is_published', 'display_order', 'id'], 'quality_public_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quality_commitments');
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'quality_visible', 'quality_heading_fa', 'quality_heading_ps', 'quality_heading_en',
                'quality_intro_fa', 'quality_intro_ps', 'quality_intro_en',
            ]);
        });
    }
};
