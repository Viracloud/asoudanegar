<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const COLUMNS = [
        'footer_follow_up_heading_fa', 'footer_follow_up_heading_ps', 'footer_follow_up_heading_en',
    ];

    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            foreach (self::COLUMNS as $column) {
                $table->text($column)->nullable();
            }
        });
    }

    public function down(): void
    {
        $settings = DB::table('settings');
        foreach (self::COLUMNS as $column) {
            $settings->orWhereNotNull($column);
        }
        if ($settings->exists()) {
            throw new RuntimeException('Saved footer follow-up headings prevent rollback.');
        }

        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(self::COLUMNS);
        });
    }
};
