<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('job_offers', function (Blueprint $table) {
            // Modifier le statut pour inclure 'pending' et 'rejected'
            // Valeurs possibles : pending, active, expired, rejected
            $table->enum('status', ['pending', 'active', 'expired', 'rejected'])
                ->default('pending')
                ->change();

            // Ajouter les colonnes d'approbation
            $table->timestamp('approved_at')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->unsignedBigInteger('rejected_by')->nullable();
            $table->text('rejection_reason')->nullable();

            // Clés étrangères
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('rejected_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('job_offers', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropForeign(['rejected_by']);
            $table->dropColumn(['approved_at', 'approved_by', 'rejected_at', 'rejected_by', 'rejection_reason']);

            // Remettre le statut comme avant
            $table->string('status')->default('active')->change();
        });
    }
};