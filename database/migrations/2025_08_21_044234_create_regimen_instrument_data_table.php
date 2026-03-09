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
        Schema::create('regimen_instrument_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('regimen_id')->constrained('regimens');
            $table->string('brand');
            $table->string('model');
            $table->string('serial_number');
            $table->string('model_prototype');
            $table->string('type_instrument');
            $table->string('maximum_range');
            $table->string('minimum_division');
            $table->string('accuracy_class');
            $table->string('uia');
            $table->string('hologram');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regimen_instrument_data');
    }
};
