<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Right to Information officers (website: Right to Information page; Admin → RTI Officers).
 * `office_level` puts a row in the Head Office table or the Regional Offices table;
 * regional rows point at a regional office branch. The province comes from the district.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rti_officers', function (Blueprint $table) {
            $table->id();
            $table->string('office_level', 20);            // head_office | regional
            $table->foreignId('regional_office_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 20)->nullable();       // Mr. / Mrs. / Dr. ...
            $table->string('name');
            $table->string('designation')->nullable();
            $table->string('rti_type', 40);                // information_officer | designated_officer
            $table->string('district', 40)->nullable();
            $table->string('address_1')->nullable();
            $table->string('address_2')->nullable();
            $table->string('address_3')->nullable();
            $table->string('telephone', 50)->nullable();
            $table->string('fax', 50)->nullable();
            $table->string('mobile', 50)->nullable();
            $table->string('email')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['office_level', 'is_published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rti_officers');
    }
};
