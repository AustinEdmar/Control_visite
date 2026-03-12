<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateManageSubjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('manage_subjects', function (Blueprint $table) {
        $table->id();
        
        // Campos existentes
        $table->string('object_left');
        $table->longText('motive');
        $table->integer('by');
        
        // Campos para audiencia
        /* $table->dateTime('consulting_date')->nullable(); // Data e hora da audiencia
        $table->integer('duration_minutes')->nullable(); // Duração em minutos
        $table->string('consulting_type')->nullable(); // Tipo de audiencia
        $table->string('consulting_status')->default('scheduled'); // Status (agendada, realizada, cancelada)
        $table->string('consultant_name')->nullable(); // Nome do consultor
        $table->text('consulting_description')->nullable(); // Descrição/pauta da audiencia
        $table->text('notes')->nullable(); // Anotações gerais
        $table->boolean('is_online')->default(false); // Se é online ou presencial
        $table->string('meeting_link')->nullable(); // Link para audiencia online
        $table->string('meeting_room')->nullable(); // Sala/local da audiencia presencial
     */
        // Foreign keys existentes
        $table->unsignedBigInteger('pvc_id');
        $table->foreign('pvc_id')->references('id')->on('pvcs')->onDelete('cascade');

        $table->unsignedBigInteger('progress_id');
        $table->foreign('progress_id')->references('id')->on('progress')->onDelete('cascade');
    
         $table->unsignedBigInteger('administrative_id')->nullable();
        $table->foreign('administrative_id')->references('id')->on('administrative')->onDelete('cascade');
         
        $table->string('user_name')->nullable();

        $table->unsignedBigInteger('visitor_id');
        $table->foreign('visitor_id')->references('id')->on('visitors')->onDelete('cascade');

        $table->unsignedBigInteger('thing_id')->nullable();
        $table->foreign('thing_id')->references('id')->on('things')->onDelete('cascade');

        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('manage_subjects');
}

}
