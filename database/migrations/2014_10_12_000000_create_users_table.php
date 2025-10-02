<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // ✅ Champ name obligatoire
            $table->string('name');

            // ✅ Email unique
            $table->string('email')->unique();
            $table->string('photo_profil')->nullable()->comment('Chemin de la photo de profil');
       
            $table->string('avatar')->nullable();
            
            // ✅ Email vérifié (optionnel)
            $table->timestamp('email_verified_at')->nullable();

            // ✅ Mot de passe
            $table->string('password');

            // ✅ Token remember
            $table->rememberToken();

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
        Schema::dropIfExists('users');
    }
}
