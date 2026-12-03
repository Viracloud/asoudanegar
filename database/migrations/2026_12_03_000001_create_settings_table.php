<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->engine('InnoDB');
            $table->unsignedTinyInteger('id')->primary();
            foreach (['fa', 'ps', 'en'] as $locale) {
                $table->string("company_name_{$locale}", 160)->nullable();
                $table->string("slogan_{$locale}")->nullable();
                $table->text("description_{$locale}")->nullable();
                $table->string("address_{$locale}")->nullable();
                $table->string("seo_title_{$locale}", 160)->nullable();
                $table->string("seo_description_{$locale}", 320)->nullable();
            }
            $table->foreignId('logo_id')->nullable()->constrained('media')->restrictOnDelete();
            $table->foreignId('favicon_id')->nullable()->constrained('media')->restrictOnDelete();
            $table->string('brand_preset', 24)->default('navy-gold');
            foreach (['phone_primary', 'phone_secondary', 'whatsapp'] as $field) {
                $table->string($field, 32)->nullable();
            }
            $table->string('email')->nullable();
            foreach (['website', 'map', 'facebook', 'instagram', 'linkedin', 'youtube'] as $field) {
                $table->string("{$field}_url", 2048)->nullable();
            }
            $table->timestamps();
        });

        DB::statement('ALTER TABLE settings ADD CONSTRAINT settings_singleton CHECK (id = 1)');
        DB::table('settings')->insert(['id' => 1]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
