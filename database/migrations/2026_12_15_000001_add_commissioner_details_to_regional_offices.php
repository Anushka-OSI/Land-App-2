<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('regional_offices', function (Blueprint $table) {
            $table->string('commissioner_name')->nullable();
            $table->string('commissioner_photo')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('regional_offices', function (Blueprint $table) {
            $table->dropColumn(['commissioner_name', 'commissioner_photo']);
        });
    }
};
