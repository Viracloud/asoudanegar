<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Preserve these values while freeing inline row space on MariaDB's near-limit settings row.
        $addressColumns = array_values(array_filter(
            ['address_fa', 'address_ps', 'address_en'],
            fn (string $field): bool => Schema::hasColumn('settings', $field)
                && Schema::getColumnType('settings', $field) !== 'text',
        ));
        if ($addressColumns !== []) {
            Schema::table('settings', function (Blueprint $table) use ($addressColumns): void {
                foreach ($addressColumns as $field) {
                    $table->text($field)->nullable()->change();
                }
            });
        }

        foreach ([
            'activities_list_eyebrow',
            'activities_list_heading',
            'activities_list_intro',
            'business_areas_intro_eyebrow',
            'business_areas_intro_heading',
            'business_areas_intro_description',
            'business_areas_intro_additional_description',
            'business_areas_collaboration_heading',
            'business_areas_collaboration_description',
            'business_areas_collaboration_primary_label',
            'business_areas_collaboration_secondary_label',
        ] as $field) {
            foreach (['fa', 'ps', 'en'] as $locale) {
                $column = "{$field}_{$locale}";
                if (! Schema::hasColumn('settings', $column)) {
                    Schema::table('settings', fn (Blueprint $table) => $table->text($column)->nullable());
                }
            }
        }

        foreach (['business_areas_introduction_visible', 'business_areas_collaboration_visible'] as $field) {
            if (! Schema::hasColumn('settings', $field)) {
                Schema::table('settings', fn (Blueprint $table) => $table->boolean($field)->default(false));
            }
        }

        foreach (['business_areas_intro_image_id', 'business_areas_collaboration_image_id'] as $field) {
            if (! Schema::hasColumn('settings', $field)) {
                Schema::table('settings', fn (Blueprint $table) => $table->foreignId($field)
                    ->nullable()->constrained('media')->restrictOnDelete());
            }
        }

        if (! Schema::hasColumn('settings', 'business_areas_collaboration_primary_destination')) {
            Schema::table('settings', fn (Blueprint $table) => $table->string('business_areas_collaboration_primary_destination', 64)
                ->default('frontend.contact'));
        }
        if (! Schema::hasColumn('settings', 'business_areas_collaboration_secondary_destination')) {
            Schema::table('settings', fn (Blueprint $table) => $table->string('business_areas_collaboration_secondary_destination', 64)->nullable());
        }
    }

    public function down(): void
    {
        throw new RuntimeException('Rolling back Business Areas presentation settings could discard administrator content.');
    }
};
