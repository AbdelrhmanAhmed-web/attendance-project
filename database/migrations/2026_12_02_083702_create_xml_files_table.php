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
        Schema::create('xml_files', function (Blueprint $table) {
            $table->id();
            $table->string('pin');
            $table->time('s_time');
            $table->string('machine_name');
            $table->string('check_type');
            $table->string('sensor_id');
            $table->date('s_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('xml_files');
    }
};
