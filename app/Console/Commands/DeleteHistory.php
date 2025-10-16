<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\History;

class DeleteHistory extends Command
{
    protected $signature = 'history:delete {--all} {--id=}';
    protected $description = 'Supprime les entrées d\'historique';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        if ($this->option('all')) {
            History::truncate(); // Supprime toutes les entrées
            $this->info('Tous les historiques ont été supprimés.');
        } elseif ($id = $this->option('id')) {
            $history = History::find($id);
            if ($history) {
                $history->delete();
                $this->info('Historique supprimé avec succès.');
            } else {
                $this->error('Historique non trouvé.');
            }
        } else {
            $this->error('Veuillez spécifier une option valide.');
        }
    }
}
