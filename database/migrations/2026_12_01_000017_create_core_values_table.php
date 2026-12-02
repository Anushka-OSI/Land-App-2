<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * "Our Values" on About Us → Overview (Admin → Vision, Mission & Values): a title and a short
 * description in English / Sinhala / Tamil, with an icon. English is in `title` / `description`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('core_values', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('title_si')->nullable();
            $table->string('title_ta')->nullable();
            $table->text('description')->nullable();
            $table->text('description_si')->nullable();
            $table->text('description_ta')->nullable();
            $table->string('icon', 50)->default('check-circle');   // a name from components/icon.blade.php
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('core_values');
    }
};
