<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('services')) {
            Schema::create('services', function (Blueprint $table) {
                $table->id();
                foreach (['fa', 'ps', 'en'] as $locale) {
                    $table->string("title_$locale", 160)->nullable();
                    $table->text("summary_$locale")->nullable();
                    $table->text("description_$locale")->nullable();
                    $table->string("slug_$locale", 160)->nullable()->unique();
                    $table->string("cta_label_$locale", 100)->nullable();
                }
                $table->foreignId('image_id')->nullable()->constrained('media')->restrictOnDelete();
                $table->unsignedInteger('display_order')->default(0);
                $table->boolean('is_published')->default(false);
                $table->boolean('show_on_homepage')->default(false);
                $table->index(['is_published', 'display_order', 'id']);
                $table->index(['is_published', 'show_on_homepage', 'display_order', 'id'], 'services_homepage_order_index');
                $table->timestamps();
            });
        }

        foreach (['fa', 'ps', 'en'] as $locale) {
            foreach (['heading', 'intro'] as $field) {
                $column = "services_{$field}_$locale";
                if (! Schema::hasColumn('settings', $column)) {
                    Schema::table('settings', fn (Blueprint $table) => $table->text($column)->nullable());
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            foreach (['fa', 'ps', 'en'] as $locale) {
                $table->dropColumn(["services_heading_$locale", "services_intro_$locale"]);
            }
        });

        Schema::dropIfExists('services');
    }
};
