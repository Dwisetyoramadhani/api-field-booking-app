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
         Schema::create('fields', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->enum('type', ['indoor', 'outdoor'])->default('indoor');
            $table->enum('grass_type', ['artificial', 'natural', 'vinyl'])->default('artificial');
            $table->integer('capacity')->default(10);
            $table->decimal('price_per_hour', 10, 2);
            $table->decimal('price_weekend', 10, 2)->nullable();
            $table->text('description')->nullable();
            $table->json('facilities')->nullable();   // ['shower', 'parking', 'scoreboard']
            $table->json('images')->nullable();
            $table->boolean('is_active')->default(true);
            $table->time('open_time')->default('08:00:00');
            $table->time('close_time')->default('23:00:00');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fields');
    }
};
