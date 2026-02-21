<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visites', function (Blueprint $table) {
            $table->id();

            $table->foreignId('demande_id')->constrained('demandes')->onDelete('cascade'); // lien vers la demande
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade'); // client
            $table->foreignId('agent_id')->constrained('users')->onDelete('cascade'); // agent responsable
            $table->foreignId('bien_id')->constrained('biens')->onDelete('cascade'); // bien à visiter

            $table->dateTime('date_visite'); // date et heure de la visite
            $table->enum('statut', ['planifiée', 'effectuée', 'annulée'])->default('planifiée');
            $table->text('remarques')->nullable(); // notes après la visite

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visites');
    }
};