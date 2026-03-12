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
        Schema::create('administrative', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); 
            
            
            $table->string('extention')->unique();

            $table->unsignedBigInteger('floor_id');

            $table->foreign('floor_id')->references('id')->on('floors')->onDelete('cascade');
            
            $table->foreignId('direction_id')->nullable()
            ->constrained('directions')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('administrative');
    }
};
