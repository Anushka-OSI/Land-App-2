<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Downloads page (Admin → Downloads): categories (one level of sub-categories), and the documents in each.
 * Names in English / Sinhala / Tamil (English in `title` / `subtitle`). Files are kept on the
 * private `local` disk under downloads/ and served by DownloadController@file.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('download_categories', function (Blueprint $table) {
            $table->id();
            // null = a main category (a card on the page); set = a sub-category shown inside that card's list
            $table->foreignId('parent_id')->nullable()->constrained('download_categories')->restrictOnDelete();
            $table->string('title');
            $table->string('title_si')->nullable();
            $table->string('title_ta')->nullable();
            $table->string('subtitle')->nullable();          // short line under the name
            $table->string('subtitle_si')->nullable();
            $table->string('subtitle_ta')->nullable();
            $table->string('icon', 50)->default('document-text');
            $table->string('color', 20)->default('teal');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['parent_id', 'is_published', 'sort_order']);
        });

        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('download_category_id')->constrained()->restrictOnDelete();
            $table->string('title');
            $table->string('title_si')->nullable();
            $table->string('title_ta')->nullable();
            $table->string('language', 2)->nullable();      // language of the document; null = all / not language-specific
            $table->string('path');                         // on the local (private) disk
            $table->string('original_name');
            $table->string('extension', 10);
            $table->unsignedBigInteger('size')->default(0); // bytes
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['download_category_id', 'is_published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('downloads');
        Schema::dropIfExists('download_categories');
    }
};
