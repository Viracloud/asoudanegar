<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            foreach (['fa', 'ps', 'en'] as $locale) {
                $table->text('contact_heading_'.$locale)->nullable();
                $table->text('contact_intro_'.$locale)->nullable();
                $table->text('business_hours_'.$locale)->nullable();
            }
            $table->boolean('contact_map_verified')->default(false);
            $table->boolean('inquiry_notifications')->default(false);
        });

        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('company', 160)->nullable();
            $table->string('email', 254);
            $table->string('phone', 32)->nullable();
            $table->string('subject', 160);
            $table->text('message');
            $table->string('locale', 2);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
        Schema::table('settings', function (Blueprint $table) {
            foreach (['fa', 'ps', 'en'] as $locale) {
                $table->dropColumn('contact_heading_'.$locale, 'contact_intro_'.$locale, 'business_hours_'.$locale);
            }
            $table->dropColumn('contact_map_verified', 'inquiry_notifications');
        });
    }
};
