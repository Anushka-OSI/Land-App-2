<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('downloads', function (Blueprint $table) {
            foreach (['si', 'ta'] as $language) {
                $table->string("path_{$language}")->nullable();
                $table->string("original_name_{$language}")->nullable();
                $table->string("extension_{$language}", 10)->nullable();
                $table->unsignedBigInteger("size_{$language}")->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('downloads', function (Blueprint $table) {
            foreach (['si', 'ta'] as $language) {
                $table->dropColumn(["path_{$language}", "original_name_{$language}", "extension_{$language}", "size_{$language}"]);
            }
        });
    }
};
