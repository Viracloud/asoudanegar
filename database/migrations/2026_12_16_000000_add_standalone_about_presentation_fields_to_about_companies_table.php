<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('about_companies', function (Blueprint $table): void {
            foreach (['fa', 'ps', 'en'] as $locale) {
                foreach ([
                    'banner_title', 'banner_subtitle',
                    'mission_title', 'vision_title', 'values_title',
                    'why_eyebrow', 'why_heading', 'why_introduction',
                    'collaboration_heading', 'collaboration_description',
                    'collaboration_primary_label', 'collaboration_secondary_label',
                    'seo_title', 'seo_description',
                ] as $field) {
                    $table->text($field.'_'.$locale)->nullable();
                }
            }

            $table->json('why_items')->nullable();
            $table->json('about_statistics')->nullable();
            $table->foreignId('banner_image_id')->nullable()->constrained('media')->restrictOnDelete();
            $table->foreignId('collaboration_image_id')->nullable()->constrained('media')->restrictOnDelete();

            $table->string('mission_icon', 32)->default('target');
            $table->string('vision_icon', 32)->default('eye');
            $table->string('values_icon', 32)->default('diamond');

            $table->boolean('banner_subtitle_visible')->default(true);
            $table->boolean('introduction_visible')->default(true);
            $table->boolean('introduction_cta_visible')->default(true);
            $table->boolean('principles_visible')->default(true);
            $table->boolean('mission_visible')->default(true);
            $table->boolean('vision_visible')->default(true);
            $table->boolean('values_visible')->default(true);
            $table->boolean('why_visible')->default(false);
            $table->boolean('about_statistics_visible')->default(false);
            $table->boolean('collaboration_visible')->default(false);
            $table->boolean('collaboration_primary_visible')->default(true);
            $table->boolean('collaboration_secondary_visible')->default(true);

            $table->string('collaboration_primary_destination', 48)->nullable();
            $table->string('collaboration_secondary_destination', 48)->nullable();
        });
    }

    public function down(): void
    {
        throw new LogicException('Removing standalone About fields would discard saved company content.');
    }
};
