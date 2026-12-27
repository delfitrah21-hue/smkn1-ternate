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
        Schema::create('ppdb_information', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('academic_year', 20);
            $table->string('title', 180);
            $table->longText('description')->nullable();
            $table->json('requirements')->nullable();
            $table->json('schedule')->nullable();
            $table->json('procedure')->nullable();
            $table->json('faq')->nullable();
            $table->string('registration_url')->nullable();
            $table->date('registration_opens_at')->nullable();
            $table->date('registration_closes_at')->nullable();
            $table->date('announcement_at')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->boolean('is_active')->default(false)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppdb_information');
    }
};
