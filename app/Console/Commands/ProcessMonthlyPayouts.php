<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ProcessMonthlyPayouts extends Command
{
    protected $signature = 'payouts:process-monthly';

    protected $description = 'Consulter les revenus mensuels cumulés sans appeler l’API Payouts suspendue';

    public function handle(): int
    {
        $this->warn('Aucun versement automatique n’est envoyé : FedaPay a suspendu Payouts. Les revenus sont enregistrés avec chaque vente confirmée.');
        $this->line('Pour un règlement de test, utilisez le bouton Sandbox dans Administration > Ventes et rémunérations.');
        return self::SUCCESS;
    }
}
