<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicules', function (Blueprint $table) {
            $table->id();

            $table->string('marque');
            $table->string('modele');
            $table->unsignedSmallInteger('annee');
            $table->string('matricule');
            $table->foreignId('client_id')->constrained('client');
            // $table->foreign('client_id')
            // ->references('id')
            // ->on('client')
            // ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vehicules');
    }
};
