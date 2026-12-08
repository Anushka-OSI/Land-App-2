<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Free-text office name entered by admins for the "Office" column. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rti_officers', function (Blueprint $table) {
            $table->string('office', 255)->nullable()->after('regional_office_id');
        });
    }

    public function down(): void
    {
        Schema::table('rti_officers', function (Blueprint $table) {
            $table->dropColumn('office');
        });
    }
};
