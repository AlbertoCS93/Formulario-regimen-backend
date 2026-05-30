<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('folio')->unique();
            $table->string('company_name');
            $table->date('date');
            $table->string('rfc')->nullable();
            $table->string('business_line');
            $table->string('company_address');
            $table->string('company_zip_code');
            $table->string('company_municipality');
            $table->string('company_state');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('type_inspection');
            $table->string('comments')->nullable();
            $table->string('user_instrument')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
