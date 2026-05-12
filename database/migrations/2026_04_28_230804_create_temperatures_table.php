<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('temperatures', function (Blueprint $table) {
            $table->id();
            $table->float('valeur');
            $table->string('capteur')->default('DS18B20');
            $table->integer('rssi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('temperatures');
    }
};
