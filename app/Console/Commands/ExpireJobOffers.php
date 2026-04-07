<?php

namespace App\Console\Commands;

use App\Models\JobOffer;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ExpireJobOffers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jobs:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire les offres d\'emploi dont la date limite est dépassée';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Mise à jour directe en base de données
        $expiredCount = JobOffer::where('status', 'active')
            ->where('deadline', '<', Carbon::now())
            ->update(['status' => 'expired']);

        // Affichage du résultat
        if ($expiredCount > 0) {
            $this->info("✅ {$expiredCount} offre(s) d'emploi ont été expirées.");
        } else {
            $this->info("📭 Aucune offre à expirer.");
        }

        return 0;
    }
}