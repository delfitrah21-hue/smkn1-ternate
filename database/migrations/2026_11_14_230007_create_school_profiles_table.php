<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('school_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('profile_key', 40)->default('main')->unique();
            $table->string('name', 180)->default('SMK Negeri 1 Kota Ternate');
            $table->string('npsn', 20)->nullable()->unique();
            $table->string('nss', 30)->nullable();
            $table->string('accreditation', 10)->nullable();
            $table->string('address')->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('principal_name', 150)->nullable();
            $table->string('principal_photo_path')->nullable();
            $table->longText('principal_message')->nullable();
            $table->longText('history')->nullable();
            $table->text('vision')->nullable();
            $table->json('mission')->nullable();
            $table->json('facilities')->nullable();
            $table->json('organization_structure')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('hero_image_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_profiles');
    }
};
