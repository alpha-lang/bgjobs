<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\CandidateProfile;
use App\Models\RecruiterProfile;
use App\Models\JobOffer;
use App\Models\Event;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Créer un recruteur
        $recruiter = User::create([
            'name' => 'BTP Bongolava SARL',
            'email' => 'recruteur@btpbongolava.mg',
            'password' => Hash::make('password123'),
            'role' => 'recruiter',
        ]);

        RecruiterProfile::create([
            'user_id' => $recruiter->id,
            'organization' => 'BTP Bongolava SARL',
            'sector' => 'Construction',
            'phone' => '034 12 345 67',
            'address' => 'Tsiroanomandidy',
            'website' => 'www.btpbongolava.mg',
        ]);

        // 2. Créer un deuxième recruteur
        $recruiter2 = User::create([
            'name' => 'Énergie Bongolava',
            'email' => 'contact@energiebongolava.mg',
            'password' => Hash::make('password123'),
            'role' => 'recruiter',
        ]);

        RecruiterProfile::create([
            'user_id' => $recruiter2->id,
            'organization' => 'Énergie Bongolava',
            'sector' => 'Énergie',
            'phone' => '034 23 456 78',
            'address' => 'Miarinarivo',
        ]);

        // 3. Créer un admin
        User::create([
            'name' => 'Admin Bongolava',
            'email' => 'admin@bongolavajobs.mg',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // 4. Créer des offres d'emploi
        JobOffer::create([
            'recruiter_id' => $recruiter->id,
            'title' => 'Maçon',
            'description' => 'Recherche maçon expérimenté pour chantiers de construction dans la région de Bongolava. Travail en équipe, respect des normes de sécurité.',
            'location' => 'Tsiroanomandidy',
            'contract_type' => 'CDI',
            'duration' => 'Permanent',
            'salary' => '300 000 - 400 000 Ar/mois',
            'contact_email' => 'recrutement@btpbongolava.mg',
            'contact_phone' => '034 12 345 67',
            'status' => 'active',
        ]);

        JobOffer::create([
            'recruiter_id' => $recruiter2->id,
            'title' => 'Électricien',
            'description' => 'Installation et maintenance électrique pour particuliers et entreprises. Débutants acceptés si motivés.',
            'location' => 'Miarinarivo',
            'contract_type' => 'CDD',
            'duration' => '6 mois renouvelable',
            'salary' => '250 000 Ar/mois',
            'contact_email' => 'contact@energiebongolava.mg',
            'contact_phone' => '034 23 456 78',
            'status' => 'active',
        ]);

        JobOffer::create([
            'recruiter_id' => $recruiter->id,
            'title' => 'Plombier',
            'description' => 'Installation et réparation de plomberie. Expérience requise.',
            'location' => 'Miarinarivo',
            'contract_type' => 'CDI',
            'duration' => 'Permanent',
            'salary' => '280 000 - 350 000 Ar/mois',
            'contact_email' => 'recrutement@btpbongolava.mg',
            'contact_phone' => '034 12 345 67',
            'status' => 'active',
        ]);

        // 5. Créer des événements
        Event::create([
            'title' => 'Salon de l\'emploi de Bongolava',
            'description' => 'Rencontrez les recruteurs de la région. Apportez vos CV !',
            'location' => 'Salle polyvalente, Tsiroanomandidy',
            'date' => '2026-05-15',
            'time' => '09:00:00',
            'type' => 'salon',
            'organizer' => 'Bongolava Jobs',
            'created_by' => 3, // admin
        ]);

        Event::create([
            'title' => 'Formation : Créer son CV efficace',
            'description' => 'Apprenez à rédiger un CV professionnel qui attire les recruteurs.',
            'location' => 'Centre de formation, Miarinarivo',
            'date' => '2026-04-10',
            'time' => '14:00:00',
            'type' => 'formation',
            'organizer' => 'ONG Éducation Pour Tous',
            'created_by' => 3,
        ]);

        $this->command->info('Données de test ajoutées avec succès !');
    }
}