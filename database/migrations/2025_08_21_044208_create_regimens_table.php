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
        Schema::create('regimens', function (Blueprint $table) {
            $table->id();
            $table->string('application');
            $table->date('application_date');
            $table->string('folio')->unique();
            $table->date('date');
            $table->string('company_name');
            $table->string('rfc')->nullable();
            $table->string('business_line')->nullable();
            $table->string('company_address');
            $table->string('company_zip_code');
            $table->string('company_municipality');
            $table->string('company_state');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->json('latitude')->nullable();
            $table->json('longitude')->nullable();
            $table->string('time_start')->nullable();
            $table->string('time_end')->nullable();
            $table->string('transport_unit')->nullable();
            $table->string('placa')->nullable();
            // $table->string('identification')->nullable();
            // $table->string('calibration_information')->nullable();
            $table->boolean('meets_standards')->default(true);
            // $table->string('team_number')->nullable();
            // $table->string('period')->nullable();
            $table->string('identificacion')->nullable();
            $table->string('calibracion')->nullable();
            $table->string('inspector')->nullable();
            $table->string('user_instrument')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regimens');
    }
};
