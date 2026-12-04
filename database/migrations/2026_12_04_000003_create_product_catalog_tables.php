<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            foreach (['fa', 'ps', 'en'] as $locale) {
                $table->string('name_'.$locale, 160);
                $table->text('description_'.$locale);
                $table->string('slug_'.$locale, 160)->unique();
            }
            $table->foreignId('image_id')->nullable()->constrained('media')->restrictOnDelete();
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->index(['is_published', 'display_order', 'id']);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            foreach (['fa', 'ps', 'en'] as $locale) {
                $table->string('name_'.$locale, 160)->nullable();
                $table->text('summary_'.$locale)->nullable();
                $table->text('description_'.$locale)->nullable();
                $table->string('slug_'.$locale, 160)->nullable()->unique();
                foreach (['dosage_form', 'strength', 'manufacturer', 'country_of_origin', 'packaging'] as $field) {
                    $table->text($field.'_'.$locale)->nullable();
                }
            }
            $table->foreignId('category_id')->nullable()->constrained('product_categories')->restrictOnDelete();
            $table->foreignId('image_id')->nullable()->constrained('media')->restrictOnDelete();
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('show_on_homepage')->default(false);
            $table->index(['category_id', 'is_published', 'display_order', 'id']);
            $table->index(['is_published', 'show_on_homepage', 'is_featured', 'display_order'], 'products_homepage_index');
            $table->timestamps();
        });

        Schema::create('product_gallery', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('media_id')->constrained('media')->restrictOnDelete();
            $table->unsignedTinyInteger('display_order');
            $table->primary(['product_id', 'media_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_gallery');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_categories');
    }
};
