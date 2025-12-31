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
       Schema::create('materiels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('Type_id')->constrained('types')->onDelete('cascade');
            $table->string('Marque');
            $table->string('Model');
            $table->string('Num_serie')->unique();
            $table->date('Date_acquisition');
            $table->enum('Etats', ['Neuf', 'Arrivage' ,'Endommagé' , 'Perdue'])->default('Neuf');
            $table->foreignId('id_categorie')->constrained('categories')->onDelete('cascade');
            $table->enum('Status', ['En cours', 'Disponible'])->default('Disponible');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materiels');
    }
};
