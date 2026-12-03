<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0185_record', function (Blueprint $table) {
            $table->id();
            $table->string('stop_name');
            $table->string('route_code');
            $table->dateTime('window_start')->nullable();
            $table->unsignedInteger('qty_good')->default(0);
            $table->unsignedInteger('quantity_count')->default(0);
            $table->boolean('approved_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0185_record');
    }
};
