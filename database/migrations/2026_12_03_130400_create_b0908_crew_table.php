<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0908_crew', function (Blueprint $table) {
            $table->id();
            $table->string('station_name');
            $table->string('skill_name');
            $table->boolean('overtime_ok')->default(false);
            $table->text('crew_note')->nullable();
            $table->unsignedInteger('hours_week')->default(0);
            $table->boolean('active_crew')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0908_crew');
    }
};
