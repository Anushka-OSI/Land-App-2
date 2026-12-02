<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * "Related Government Organizations" in the site footer (Admin → Related Organizations).
 * Name in English / Sinhala / Tamil (English in `name`) and the organization's website.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('related_links', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_si')->nullable();
            $table->string('name_ta')->nullable();
            $table->string('url', 500);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('related_links');
    }
};
