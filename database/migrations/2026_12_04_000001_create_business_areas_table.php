<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('business_areas')) {
            Schema::create('business_areas', function (Blueprint $table) {
                $table->id();
                foreach (['fa', 'ps', 'en'] as $locale) {
                    $table->string("title_$locale", 160)->nullable();
                    $table->string("summary_$locale", 500)->nullable();
                    $table->text("description_$locale")->nullable();
                    $table->string("slug_$locale", 160)->nullable()->unique();
                }
                $table->foreignId('primary_image_id')->nullable()->constrained('media')->restrictOnDelete();
                $table->foreignId('secondary_image_id')->nullable()->constrained('media')->restrictOnDelete();
                $table->unsignedInteger('display_order')->default(0);
                $table->boolean('is_published')->default(false);
                $table->boolean('show_on_homepage')->default(false);
                $table->index(['is_published', 'display_order', 'id']);
                $table->timestamps();
            });

        }

        foreach (['fa', 'ps', 'en'] as $locale) {
            $heading = "activities_heading_$locale";
            $intro = "activities_intro_$locale";
            $addHeading = ! Schema::hasColumn('settings', $heading);
            $addIntro = ! Schema::hasColumn('settings', $intro);
            Schema::table('settings', function (Blueprint $table) use ($heading, $intro, $addHeading, $addIntro) {
                if ($addHeading) {
                    $table->text($heading)->nullable();
                } else {
                    $table->text($heading)->nullable()->change();
                }
                if ($addIntro) {
                    $table->text($intro)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            foreach (['fa', 'ps', 'en'] as $locale) {
                $table->dropColumn(["activities_heading_$locale", "activities_intro_$locale"]);
            }
        });

        Schema::dropIfExists('business_areas');
    }
};
