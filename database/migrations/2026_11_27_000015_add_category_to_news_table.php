<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * News items get a type: 'news' (default) or 'announcement'.
 * Announcements are important notices (e.g. Section 13 public inquiries) – shown in their own
 * tab on the Media Centre page and over the homepage hero. Existing items stay 'news'.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->string('category', 20)->default('news')->after('id');
            $table->index(['category', 'is_published', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropIndex(['category', 'is_published', 'published_at']);
            $table->dropColumn('category');
        });
    }
};
