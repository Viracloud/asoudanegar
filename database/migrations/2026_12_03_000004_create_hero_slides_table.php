<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->engine('InnoDB');
            $table->id();
            foreach (['fa', 'ps', 'en'] as $locale) {
                $table->string('headline_'.$locale, 120)->nullable();
                $table->string('subtitle_'.$locale, 100)->nullable();
                $table->string('description_'.$locale, 400)->nullable();
                $table->string('primary_label_'.$locale, 60)->nullable();
                $table->string('secondary_label_'.$locale, 60)->nullable();
            }
            $table->foreignId('desktop_image_id')->nullable()->constrained('media')->restrictOnDelete();
            $table->foreignId('mobile_image_id')->nullable()->constrained('media')->restrictOnDelete();
            foreach (['primary', 'secondary'] as $cta) {
                $table->string($cta.'_type', 16)->nullable();
                $table->string($cta.'_destination', 2048)->nullable();
            }
            $table->enum('alignment', ['start', 'center', 'end'])->default('start');
            $table->unsignedTinyInteger('overlay')->default(65);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->unsignedTinyInteger('publication_slot')->nullable()->unique();
            $table->index(['sort_order', 'id']);
            $table->timestamps();
        });

        DB::statement('ALTER TABLE hero_slides
            ADD CONSTRAINT hero_slides_overlay_range CHECK (overlay BETWEEN 60 AND 90),
            ADD CONSTRAINT hero_slides_publication_range CHECK (publication_slot BETWEEN 1 AND 3),
            ADD CONSTRAINT hero_slides_published_desktop CHECK (publication_slot IS NULL OR desktop_image_id IS NOT NULL)');
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
