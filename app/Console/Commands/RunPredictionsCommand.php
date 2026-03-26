<?php

namespace App\Console\Commands;

use App\Models\FootballMatch;
use App\Services\PredictionService;
use Illuminate\Console\Command;

class RunPredictionsCommand extends Command
{
    protected $signature = 'football:predict {--match_id= : Specific match ID to predict}';
    protected $description = 'Run ML predictions for upcoming matches';

    public function handle(PredictionService $service): int
    {
        if ($matchId = $this->option('match_id')) {
            $match = FootballMatch::find($matchId);
            if (!$match) {
                $this->error("Match #{$matchId} not found.");
                return 1;
            }
            $prediction = $service->predictMatch($match);
            if ($prediction) {
                $this->info("Prediction created for match #{$matchId}");
            } else {
                $this->warn("Prediction failed for match #{$matchId}");
            }
            return 0;
        }

        // Predict all scheduled matches
        $matches = FootballMatch::scheduled()->get();
        $this->info("Predicting {$matches->count()} matches...");

        $bar = $this->output->createProgressBar($matches->count());
        foreach ($matches as $match) {
            $service->predictMatch($match);
            $bar->advance();
        }
        $bar->finish();

        // Evaluate existing predictions
        $evaluated = $service->evaluatePredictions();
        $this->newLine();
        $this->info("Evaluated {$evaluated} prediction(s) accuracy.");

        return 0;
    }
}
