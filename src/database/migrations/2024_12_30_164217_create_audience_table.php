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
        Schema::create('audience', function (Blueprint $table) {
        $table->id();
        
        $table->dateTime('consulting_date')->nullable(); // Data e hora da audiencia
       
        $table->string('from_at')->nullable(); // Tipo de 
        $table->string('consulting_status')->default('scheduled'); // Status (agendada, realizada, cancelada)
        
        $table->text('consulting_description')->nullable(); // Descrição/pauta da audiencia
       
        $table->boolean('is_online')->default(false); // Se é online ou presencial
        $table->string('meeting_link')->nullable(); // Link para audiencia online
        $table->string('meeting_room')->nullable(); // Sala/local da audiencia presencial
        $table->string('email')->nullable(); // email
        $table->unsignedBigInteger('user_id');
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        $table->unsignedBigInteger('visitor_id');
        $table->foreign('visitor_id')->references('id')->on('visitors')->onDelete('cascade');

        
        $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audience');
    }
};
