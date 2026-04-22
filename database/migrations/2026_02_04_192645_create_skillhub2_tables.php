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
        // Table commentaire
        Schema::create('commentaire', function (Blueprint $table) {
            $table->id();
            $table->string('commentaire', 150);
            $table->string('reaction', 20);
        });

        // Table utilisateur
        Schema::create('utilisateur', function (Blueprint $table) {
            $table->id();
            $table->enum('role', ['APPRENANT', 'FORMATEUR', 'ADMIN']);
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('tel', 20)->nullable();
            $table->string('email', 191)->unique();  
            $table->string('password', 255);
            $table->datetime('date_creation')->useCurrent();
        });

        // Table categorie 
        Schema::create('categorie', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->text('description')->nullable();
        });

        // Table formation
        Schema::create('formation', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 150);
            $table->text('description')->nullable();
            $table->decimal('prix', 10, 2);
            $table->integer('duree');
            $table->enum('niveau', ['DEBUTANT', 'INTERMEDIAIRE', 'AVANCE']);
            $table->date('date_debut')->nullable();
            $table->boolean('est_archive')->default(false);
            $table->unsignedBigInteger('id_categorie');
            $table->unsignedBigInteger('id_formateur');
            $table->datetime('date_maj');
            
            // Clés étrangères
            $table->foreign('id_categorie')
                  ->references('id')
                  ->on('categorie')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');
            
            $table->foreign('id_formateur')
                  ->references('id')
                  ->on('utilisateur')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');
            
            // Index
            $table->index('id_categorie');
            $table->index('id_formateur');
        });

        // Table inscription
        Schema::create('inscription', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_utilisateur');
            $table->unsignedBigInteger('id_formation');
            $table->datetime('datetime')->useCurrent();
            $table->enum('statut', ['EN_COURS', 'TERMINEE', 'ANNULEE'])->default('EN_COURS');
            
            // Clés étrangères
            $table->foreign('id_utilisateur')
                  ->references('id')
                  ->on('utilisateur')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            
            $table->foreign('id_formation')
                  ->references('id')
                  ->on('formation')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            
            // Contraintes et index
            $table->unique(['id_utilisateur', 'id_formation']);
            $table->index('id_formation');
        });

        // Table paiement
        Schema::create('paiement', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_inscription');
            $table->decimal('montant', 10, 2);
            $table->enum('statut', ['PAYE', 'EN_ATTENTE', 'ANNULE'])->default('EN_ATTENTE');
            $table->datetime('datetime')->useCurrent();
            
            // Clé étrangère
            $table->foreign('id_inscription')
                  ->references('id')
                  ->on('inscription')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            
            // Index
            $table->index('id_inscription');
        });
    }

};