<?php
namespace App\Console\Commands;

use App\Enums\TrainingSessionsStatus;
use App\Models\TrainingSession;
use Illuminate\Console\Command;

class UpdateTrainingSessionStatuses extends Command
{
    protected $signature = 'training-sessions:update-statuses';

    protected $description = 'Actualise automatiquement les statuts des sessions de formation';

    public function handle(): int
    {
        $today = today()->toDateString();

        // 1. Terminer les sessions dont la date de fin est dépassée.
        $completed = TrainingSession::query()
            ->whereIn('status', [
                TrainingSessionsStatus::A_VENIR->value,
                TrainingSessionsStatus::EN_COURS->value,
            ])
            ->whereDate('end_date', '<', $today)
            ->update([
                'status' => TrainingSessionsStatus::TERMINEE->value,
            ]);

        // 2. Démarrer les sessions dont la date de début est atteinte.
        $started = TrainingSession::query()
            ->where('status', TrainingSessionsStatus::A_VENIR->value)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->update([
                'status' => TrainingSessionsStatus::EN_COURS->value,
            ]);

        $this->info("Sessions démarrées : {$started}");
        $this->info("Sessions terminées : {$completed}");

        return self::SUCCESS;
    }
}
