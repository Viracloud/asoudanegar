<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const COLUMNS = [
        'footer_follow_up_description_fa', 'footer_follow_up_description_ps', 'footer_follow_up_description_en',
        'footer_follow_up_button_label_fa', 'footer_follow_up_button_label_ps', 'footer_follow_up_button_label_en',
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
            throw new RuntimeException('Saved email form copy prevents rollback.');
        }

        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(self::COLUMNS);
        });
    }
};
