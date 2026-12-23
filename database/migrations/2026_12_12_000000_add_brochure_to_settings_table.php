<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('settings', 'brochure_path')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->text('brochure_path')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('settings', 'brochure_path')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('brochure_path');
            });
        }
    }
};
