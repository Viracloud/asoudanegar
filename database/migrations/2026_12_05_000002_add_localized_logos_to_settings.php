<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const FIELDS = ['logo_en_id', 'logo_rtl_id', 'logo_dark_en_id', 'logo_dark_rtl_id'];

    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            foreach (self::FIELDS as $field) {
                $table->foreignId($field)->nullable()->constrained('media')->restrictOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            foreach (self::FIELDS as $field) {
                $table->dropConstrainedForeignId($field);
            }
        });
    }
};
