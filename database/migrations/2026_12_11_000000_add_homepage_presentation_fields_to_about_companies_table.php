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
                foreach (['about_tab_label', 'vision_tab_label', 'contact_tab_label', 'statistic_label',
                    'checklist_item_one', 'checklist_item_two', 'checklist_item_three',
                    'overlay_heading', 'overlay_link_label', 'contact_tab_description'] as $field) {
                    $table->text($field.'_'.$locale)->nullable();
                }
            }

            $table->string('statistic_value', 20)->nullable();
            $table->boolean('statistic_visible')->default(false);
            $table->string('overlay_destination', 40)->nullable();
        });
    }

    public function down(): void
    {
        throw new LogicException('Removing the homepage fields would discard saved company content.');
    }
};
