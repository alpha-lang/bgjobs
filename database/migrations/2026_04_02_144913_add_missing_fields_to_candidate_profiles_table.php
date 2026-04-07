<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('candidate_profiles', function (Blueprint $table) {
            // Photo de profil
            $table->string('photo_path')->nullable()->after('cv_path');

            // Identité
            $table->string('gender')->nullable()->after('age');
            $table->text('address')->nullable()->after('location');

            // Certifications et langues
            $table->text('certifications')->nullable()->after('educations');
            $table->text('languages')->nullable()->after('certifications');

            // Liens sociaux
            $table->string('portfolio')->nullable()->after('languages');
            $table->string('linkedin')->nullable()->after('portfolio');
            $table->string('github')->nullable()->after('linkedin');
        });
    }

    public function down(): void
    {
        Schema::table('candidate_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'photo_path',
                'gender',
                'address',
                'certifications',
                'languages',
                'portfolio',
                'linkedin',
                'github'
            ]);
        });
    }
};