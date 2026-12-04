<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->engine('InnoDB');
            $table->id();
            $table->foreignId('menu_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('label_fa', 120);
            $table->string('label_ps', 120);
            $table->string('label_en', 120);
            $table->string('link_type', 16);
            $table->string('destination', 2048);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('new_window')->default(false);
            $table->boolean('is_cta')->default(false);
            $table->timestamps();

            $table->unique(['menu_id', 'id']);
            $table->index(['menu_id', 'parent_id', 'sort_order', 'id'], 'menu_items_tree_index');
            $table->foreign(['menu_id', 'parent_id'])
                ->references(['menu_id', 'id'])->on('menu_items')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
