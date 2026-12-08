<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** RTI officers no longer have a title (Mr./Mrs./…) – drop the column. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rti_officers', function (Blueprint $table) {
            $table->dropColumn('title');
        });
    }

    public function down(): void
    {
        Schema::table('rti_officers', function (Blueprint $table) {
            $table->string('title', 20)->nullable()->after('regional_office_id');
        });
    }
};
