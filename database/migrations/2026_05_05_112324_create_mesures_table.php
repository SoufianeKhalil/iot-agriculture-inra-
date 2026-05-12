<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('mesures', function (Blueprint $table) {
            $table->id();
            // 6 DS18B20 température sol
            $table->float('s1')->nullable();
            $table->float('s2')->nullable();
            $table->float('s3')->nullable();
            $table->float('s4')->nullable();
            $table->float('s5')->nullable();
            $table->float('s6')->nullable();
            // 3 AM2301 température air
            $table->float('t1')->nullable();
            $table->float('t2')->nullable();
            $table->float('t3')->nullable();
            // 3 AM2301 humidité
            $table->float('h1')->nullable();
            $table->float('h2')->nullable();
            $table->float('h3')->nullable();
            // Signal LoRa
            $table->integer('rssi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('mesures');
    }
};
