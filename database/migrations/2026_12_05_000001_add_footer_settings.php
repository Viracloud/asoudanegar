<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->text('footer_quick_heading_fa')->nullable();
            $table->text('footer_quick_heading_ps')->nullable();
            $table->text('footer_quick_heading_en')->nullable();
            $table->text('footer_business_heading_fa')->nullable();
            $table->text('footer_business_heading_ps')->nullable();
            $table->text('footer_business_heading_en')->nullable();
            $table->text('footer_contact_heading_fa')->nullable();
            $table->text('footer_contact_heading_ps')->nullable();
            $table->text('footer_contact_heading_en')->nullable();
            $table->text('footer_copyright_fa')->nullable();
            $table->text('footer_copyright_ps')->nullable();
            $table->text('footer_copyright_en')->nullable();

            $table->boolean('footer_company_visible')->default(true);
            $table->boolean('footer_quick_visible')->default(true);
            $table->boolean('footer_business_visible')->default(true);
            $table->boolean('footer_contact_visible')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'footer_quick_heading_fa', 'footer_quick_heading_ps', 'footer_quick_heading_en',
                'footer_business_heading_fa', 'footer_business_heading_ps', 'footer_business_heading_en',
                'footer_contact_heading_fa', 'footer_contact_heading_ps', 'footer_contact_heading_en',
                'footer_copyright_fa', 'footer_copyright_ps', 'footer_copyright_en',
                'footer_company_visible', 'footer_quick_visible',
                'footer_business_visible', 'footer_contact_visible',
            ]);
        });
    }
};
