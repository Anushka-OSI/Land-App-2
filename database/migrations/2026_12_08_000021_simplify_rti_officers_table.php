<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Simplify RTI officers: one address instead of address lines 1–3; drop the
 * designation, fax and mobile columns. Existing rows lose that data (accepted).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rti_officers', function (Blueprint $table) {
            $table->text('address')->nullable()->after('district');
        });

        Schema::table('rti_officers', function (Blueprint $table) {
            $table->dropColumn(['address_1', 'address_2', 'address_3', 'designation', 'fax', 'mobile']);
        });
    }

    public function down(): void
    {
        Schema::table('rti_officers', function (Blueprint $table) {
            $table->string('designation')->nullable();
            $table->string('address_1')->nullable();
            $table->string('address_2')->nullable();
            $table->string('address_3')->nullable();
            $table->string('fax', 50)->nullable();
            $table->string('mobile', 50)->nullable();
        });

        Schema::table('rti_officers', function (Blueprint $table) {
            $table->dropColumn('address');
        });
    }
};
