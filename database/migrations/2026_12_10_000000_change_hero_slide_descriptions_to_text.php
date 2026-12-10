<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            foreach (['fa', 'ps', 'en'] as $locale) {
                $table->text('description_'.$locale)->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        $hasLongDescriptions = DB::table('hero_slides')->whereRaw(
            'CHAR_LENGTH(description_fa) > 400 OR CHAR_LENGTH(description_ps) > 400 OR CHAR_LENGTH(description_en) > 400'
        )->exists();

        if ($hasLongDescriptions) {
            throw new \RuntimeException('Hero slide descriptions contain more than 400 characters and cannot be safely shortened.');
        }

        Schema::table('hero_slides', function (Blueprint $table) {
            foreach (['fa', 'ps', 'en'] as $locale) {
                $table->string('description_'.$locale, 400)->nullable()->change();
            }
        });
    }
};
