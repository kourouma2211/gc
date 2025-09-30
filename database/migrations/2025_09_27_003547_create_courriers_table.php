<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCourriersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('courriers', function (Blueprint $table) {
        $table->id();
        $table->string('objet');
        $table->string('reference')->unique();
        $table->text('description')->nullable();
        $table->date('date_reception')->nullable();
        $table->date('date_envoi')->nullable();
        $table->string('expediteur')->nullable();
        $table->string('destinataire')->nullable();
        $table->unsignedBigInteger('type_id');
        $table->string('fichier_joint')->nullable();
        $table->enum('sens', ['entrant', 'sortant']);
        $table->enum('statut', ['en_attente', 'en_cours', 'traité', 'archivé'])->default('en_attente');
        $table->unsignedBigInteger('utilisateur_id');
        $table->timestamps();
        $table->softDeletes();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('courriers');
    }
}
