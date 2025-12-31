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
        //Type
        Schema::create('types', function (Blueprint $table) {
            $table->id();
            $table->string('Nom');
            $table->timestamps();
        });

        // Categories
         Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('Nom');
            $table->string('description');
            $table->foreignId('id_type')->constrained('types');
            $table->timestamps();
        });

        Schema::table('types', function (Blueprint $table) {
            $table->foreignId('id_categorie')->nullable()->constrained('categories')->onDelete('cascade');
        });

        // Materiel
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
        
        // Employers
        Schema::create('employers', function (Blueprint $table) {
            $table->id();
            $table->string('Nom');
            $table->string('Prenom');
            $table->integer('Num');
            $table->string('Email');
            $table->string('Service');
            $table->enum('genre', ['H', 'F']);
            $table->string('matricule')->unique(); 
            $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });

        // Demande
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->enum('motif', [ 'travail_quotidien',
                                    'defaillance_materiel',
                                    'defaillance_machine',
                                    'securite_confort',
                                    'evolution_poste',
                                    'nouvel_employe',
                                    'performance_innovation'
                                    ])->default('defaillance_materiel');
            $table->string('description');
            $table->date('Date');
            
            $table->foreignId('id_materiel')->nullable()->constrained('materiels')->onDelete('cascade');
            $table->foreignId('id_employer')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });

        //marque
        Schema::create('Marque', function (Blueprint $table) {
            $table->id();
            $table->string('Nom');
            $table->foreignId('id_demande')->nullable()->constrained('demandes')->onDelete('cascade');
            $table->timestamps();
        });

         //model
        Schema::create('Models', function (Blueprint $table) {
            $table->id();
            $table->string('Nom');
            $table->foreignId('id_demande')->nullable()->constrained('demandes')->onDelete('cascade');
            $table->timestamps();
        });


        // ajout dans demande 

        Schema::table('demandes', function (Blueprint $table) {
            $table->foreignId('id_marque')->nullable()->constrained('Marque');
            $table->foreignId('id_model')->nullable()->constrained('Models');
        });

        // Affectation
         Schema::create('affectations', function (Blueprint $table) {
            $table->id();
            $table->date('Date');
            $table->foreignId('id_employer')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('id_materiel')->constrained('materiels');
            $table->foreignId('id_type')->nullable()->constrained('types')->onDelete('cascade');
            $table->foreignId('id_categorie')->nullable()->constrained('categories')->onDelete('cascade');
            $table->foreignId('id_demande')->nullable()->constrained('demandes')->onDelete('cascade');
            $table->timestamps();
        });
        // Historiques
        Schema::create('historiques', function (Blueprint $table) {
            $table->id();
            $table->date('Date');
            $table->foreignId('id_employer')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('id_materiel')->constrained('materiels');
            $table->foreignId('id_type')->nullable()->constrained('types')->onDelete('cascade');
            $table->foreignId('id_categorie')->nullable()->constrained('categories')->onDelete('cascade');
            $table->foreignId('id_demande')->nullable()->constrained('demandes')->onDelete('cascade');
            $table->string('action');
            $table->timestamps();
        });

        // Retour materiel
         Schema::create('retour_materiel', function (Blueprint $table) {
            $table->id();
            $table->date('Date');
            $table->foreignId('id_affectation')->constrained('affectations')->onDelete('cascade');
            $table->unsignedBigInteger('id_user');
            $table->foreign('id_user')->references('id_employer')->on('affectations')->onDelete('cascade');
            $table->unsignedBigInteger('id_materiel');
            $table->foreign('id_materiel')->references('id_materiel')->on('affectations')->onDelete('cascade');
            $table->enum('Etats', ['Bon','Endommagé' , 'Perdue','Incertains'])->default('Bon');
            $table->timestamps();
        });

        Schema::create('historiques_retour', function (Blueprint $table) {
            $table->id();
            $table->date('Date');
            $table->foreignId('id_affectation')->constrained('affectations')->onDelete('cascade');
            $table->foreignId('id_user')->references('id_employer')->on('affectations')->onDelete('cascade');
            $table->foreignId('id_materiel')->references('id_materiel')->on('affectations')->onDelete('cascade');
            $table->enum('Etats', ['Bon','Endommagé' , 'Perdue','Incertains'])->default('Bon');
            $table->string('action'); // 'created' ou 'updated'
            $table->timestamps();
        });

        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->date('Date');
            $table->foreignId('type_id')->nullable()->constrained('types')->onDelete('set null');
            $table->foreignId('categorie_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->foreignId('materiel_id')->constrained('materiels')->onDelete('cascade');    
            $table->integer('quantite')->default(0);
            $table->decimal('prix_unitaire', 10, 2)->nullable();
            $table->decimal('montant_total', 10, 2)->nullable();
    
            $table->timestamps();
        });

        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->date('Date');
            $table->foreignId('materiel_id')->constrained('materiels')->onDelete('cascade');
            $table->enum('type', ['entree', 'sortie', 'affectation', 'retour', 'ajustement_plus','ajustement_moins']);
            $table->integer('quantite');
            $table->string('motif')->nullable();
            $table->timestamps();
        });


    }
    

    public function down(): void {
        Schema::dropIfExists('historiques');
    }

    /**
     * Reverse the migrations.
     */
   
};
