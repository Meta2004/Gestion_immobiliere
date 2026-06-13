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
        Schema::table('visites', function (Blueprint $table) {
            // Make demande_id nullable
            $table->foreignId('demande_id')->nullable()->change();

            // Modify statut column to be a string instead of enum to accept 'Planifiée', etc.
            $table->string('statut')->default('Planifiée')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visites', function (Blueprint $table) {
            $table->foreignId('demande_id')->nullable(false)->change();
            $table->enum('statut', ['planifiée', 'effectuée', 'annulée'])->default('planifiée')->change();
        });
    }
};
