<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_companies', function (Blueprint $table) {
            $table->engine('InnoDB');
            $table->unsignedTinyInteger('id')->primary();
            foreach (['fa', 'ps', 'en'] as $locale) {
                $table->string("eyebrow_{$locale}", 120)->nullable();
                $table->string("heading_{$locale}", 160)->nullable();
                $table->string("cta_label_{$locale}", 100)->nullable();
                foreach (['introduction', 'description', 'mission', 'vision', 'values'] as $field) {
                    $table->text("{$field}_{$locale}")->nullable();
                }
            }
            $table->foreignId('primary_image_id')->nullable()->constrained('media')->restrictOnDelete();
            $table->foreignId('secondary_image_id')->nullable()->constrained('media')->restrictOnDelete();
            $table->string('cta_destination', 40)->nullable();
            $table->boolean('is_published')->default(false);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        DB::statement('ALTER TABLE about_companies ADD CONSTRAINT about_companies_singleton CHECK (id = 1)');
        DB::table('about_companies')->insert(['id' => 1]);
    }

    public function down(): void
    {
        Schema::dropIfExists('about_companies');
    }
};
