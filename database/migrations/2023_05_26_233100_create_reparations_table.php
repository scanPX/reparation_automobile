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
        Schema::create('reparations', function (Blueprint $table) {
            $table->id();

            $table->text('descriptionProblem');
            $table->date('date_demand');
            $table->date('date_debuit');
            $table->date('date_fin');
            $table->decimal('cout_service', 10, 2);
            $table->decimal('cout_piece', 10, 2);

            $table->foreignId('client_id')->constrained('client');
            $table->foreignId('technicien_id')->constrained('technicien');
            $table->foreignId('services_id')->constrained('services');
            $table->foreignId('vehicules_id')->constrained('vehicules');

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
        Schema::dropIfExists('reparations');
    }
};

