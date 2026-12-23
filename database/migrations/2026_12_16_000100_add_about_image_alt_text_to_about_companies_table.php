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
                foreach (['primary_image_alt', 'secondary_image_alt', 'collaboration_image_alt'] as $field) {
                    $table->text($field.'_'.$locale)->nullable();
                }
            }
        });
    }

    public function down(): void
    {
        throw new LogicException('Removing About image alt text would discard saved localized metadata.');
    }
};
