<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * "Our Ministers" on the homepage (Admin → Ministers): photo, name and designation (post) in
 * English / Sinhala / Tamil. English is in `name` / `designation`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ministers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_si')->nullable();
            $table->string('name_ta')->nullable();
            $table->string('designation');
            $table->string('designation_si')->nullable();
            $table->string('designation_ta')->nullable();
            $table->string('photo')->nullable();             // path on the public disk
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ministers');
    }
};
