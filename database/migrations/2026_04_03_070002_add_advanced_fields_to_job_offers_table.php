<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('job_offers', function (Blueprint $table) {
            // Salaire (fourchette)
            $table->string('salary_min')->nullable()->after('salary');
            $table->string('salary_max')->nullable()->after('salary_min');

            // Profil recherché
            $table->string('experience_level')->nullable()->after('salary_max');
            $table->string('education_level')->nullable()->after('experience_level');

            // Poste
            $table->integer('positions_count')->default(1)->after('education_level');

            // Date limite
            $table->date('deadline')->nullable()->after('positions_count');

            // Métadonnées
            $table->text('tags')->nullable()->after('deadline');
            $table->text('benefits')->nullable()->after('tags');

            // Options
            $table->boolean('is_remote')->default(false)->after('benefits');
            $table->boolean('is_urgent')->default(false)->after('is_remote');
        });
    }

    public function down(): void
    {
        Schema::table('job_offers', function (Blueprint $table) {
            $table->dropColumn([
                'salary_min',
                'salary_max',
                'experience_level',
                'education_level',
                'positions_count',
                'deadline',
                'tags',
                'benefits',
                'is_remote',
                'is_urgent'
            ]);
        });
    }
};