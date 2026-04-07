<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('job_offers', function (Blueprint $table) {
            // Ajout des colonnes sector et profession après contract_type
            $table->string('sector')->nullable()->after('contract_type');
            $table->string('profession')->nullable()->after('sector');

            // Optionnel : ajout d'index pour améliorer les performances des filtres
            $table->index('sector');
            $table->index('profession');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_offers', function (Blueprint $table) {
            // Suppression des colonnes et des index
            $table->dropIndex(['sector']);
            $table->dropIndex(['profession']);
            $table->dropColumn(['sector', 'profession']);
        });
    }
};