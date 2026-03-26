<?php

namespace Database\Seeders;

use App\Models\FootballMatch;
use App\Models\League;
use App\Models\MatchContext;
use App\Models\MatchStatistic;
use App\Models\Prediction;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ========== LEAGUES ==========
        $leagues = [
            ['name' => 'La Liga', 'country' => 'Spain', 'type' => 'league', 'season' => 2025],
            ['name' => 'Premier League', 'country' => 'England', 'type' => 'league', 'season' => 2025],
            ['name' => 'Serie A', 'country' => 'Italy', 'type' => 'league', 'season' => 2025],
            ['name' => 'Bundesliga', 'country' => 'Germany', 'type' => 'league', 'season' => 2025],
            ['name' => 'Ligue 1', 'country' => 'France', 'type' => 'league', 'season' => 2025],
            ['name' => 'Champions League', 'country' => 'Europe', 'type' => 'international', 'season' => 2025],
        ];

        $leagueModels = [];
        foreach ($leagues as $league) {
            $leagueModels[$league['name']] = League::create($league);
        }

        // ========== TEAMS ==========
        $teamsData = [
            ['name' => 'Real Madrid', 'short_name' => 'RMA', 'country' => 'Spain', 'venue_name' => 'Santiago Bernabéu'],
            ['name' => 'Barcelona', 'short_name' => 'BAR', 'country' => 'Spain', 'venue_name' => 'Spotify Camp Nou'],
            ['name' => 'Atlético Madrid', 'short_name' => 'ATM', 'country' => 'Spain', 'venue_name' => 'Metropolitano'],
            ['name' => 'Manchester City', 'short_name' => 'MCI', 'country' => 'England', 'venue_name' => 'Etihad Stadium'],
            ['name' => 'Liverpool', 'short_name' => 'LIV', 'country' => 'England', 'venue_name' => 'Anfield'],
            ['name' => 'Arsenal', 'short_name' => 'ARS', 'country' => 'England', 'venue_name' => 'Emirates Stadium'],
            ['name' => 'Chelsea', 'short_name' => 'CHE', 'country' => 'England', 'venue_name' => 'Stamford Bridge'],
            ['name' => 'Bayern Munich', 'short_name' => 'BAY', 'country' => 'Germany', 'venue_name' => 'Allianz Arena'],
            ['name' => 'Borussia Dortmund', 'short_name' => 'BVB', 'country' => 'Germany', 'venue_name' => 'Signal Iduna Park'],
            ['name' => 'Inter Milan', 'short_name' => 'INT', 'country' => 'Italy', 'venue_name' => 'San Siro'],
            ['name' => 'AC Milan', 'short_name' => 'ACM', 'country' => 'Italy', 'venue_name' => 'San Siro'],
            ['name' => 'Juventus', 'short_name' => 'JUV', 'country' => 'Italy', 'venue_name' => 'Allianz Stadium'],
            ['name' => 'Napoli', 'short_name' => 'NAP', 'country' => 'Italy', 'venue_name' => 'Diego Maradona'],
            ['name' => 'PSG', 'short_name' => 'PSG', 'country' => 'France', 'venue_name' => 'Parc des Princes'],
            ['name' => 'Marseille', 'short_name' => 'OM', 'country' => 'France', 'venue_name' => 'Vélodrome'],
            ['name' => 'Tottenham', 'short_name' => 'TOT', 'country' => 'England', 'venue_name' => 'Tottenham Stadium'],
            ['name' => 'Manchester United', 'short_name' => 'MUN', 'country' => 'England', 'venue_name' => 'Old Trafford'],
            ['name' => 'Sevilla', 'short_name' => 'SEV', 'country' => 'Spain', 'venue_name' => 'Sánchez-Pizjuán'],
            ['name' => 'Bayer Leverkusen', 'short_name' => 'LEV', 'country' => 'Germany', 'venue_name' => 'BayArena'],
            ['name' => 'RB Leipzig', 'short_name' => 'RBL', 'country' => 'Germany', 'venue_name' => 'Red Bull Arena'],
        ];

        $teams = [];
        foreach ($teamsData as $teamData) {
            $teams[$teamData['name']] = Team::create($teamData);
        }

        // League-team mapping for match generation
        $leagueTeams = [
            'La Liga' => ['Real Madrid', 'Barcelona', 'Atlético Madrid', 'Sevilla'],
            'Premier League' => ['Manchester City', 'Liverpool', 'Arsenal', 'Chelsea', 'Tottenham', 'Manchester United'],
            'Serie A' => ['Inter Milan', 'AC Milan', 'Juventus', 'Napoli'],
            'Bundesliga' => ['Bayern Munich', 'Borussia Dortmund', 'Bayer Leverkusen', 'RB Leipzig'],
            'Ligue 1' => ['PSG', 'Marseille'],
        ];

        // ========== GENERATE MATCHES ==========
        $matchId = 0;
        $importanceOptions = ['regular', 'derby', 'final', 'semifinal', 'quarterfinal', 'knockout', 'group_stage'];

        foreach ($leagueTeams as $leagueName => $teamNames) {
            $league = $leagueModels[$leagueName];

            // Generate round-robin matches (each team plays each other twice)
            for ($i = 0; $i < count($teamNames); $i++) {
                for ($j = $i + 1; $j < count($teamNames); $j++) {
                    $homeTeam = $teams[$teamNames[$i]];
                    $awayTeam = $teams[$teamNames[$j]];

                    // First leg (finished, in the past)
                    $matchDate = Carbon::now()->subDays(rand(7, 90));
                    $homeGoals = $this->weightedRandom([0 => 15, 1 => 30, 2 => 25, 3 => 15, 4 => 10, 5 => 5]);
                    $awayGoals = $this->weightedRandom([0 => 20, 1 => 30, 2 => 25, 3 => 15, 4 => 7, 5 => 3]);
                    $homeXg = round($homeGoals + (rand(-8, 8) / 10), 2);
                    $awayXg = round($awayGoals + (rand(-8, 8) / 10), 2);
                    $homeXg = max(0.1, $homeXg);
                    $awayXg = max(0.1, $awayXg);

                    $match = FootballMatch::create([
                        'league_id' => $league->id,
                        'home_team_id' => $homeTeam->id,
                        'away_team_id' => $awayTeam->id,
                        'match_date' => $matchDate,
                        'status' => 'finished',
                        'home_goals' => $homeGoals,
                        'away_goals' => $awayGoals,
                        'round' => 'Matchday ' . rand(1, 38),
                    ]);

                    $this->createMatchStats($match, $homeTeam, $awayTeam, $homeXg, $awayXg);
                    $this->createMatchContext($match, $importanceOptions);
                    $this->createPrediction($match, $homeGoals, $awayGoals);

                    // Second leg (scheduled, in the future)
                    $futureMatch = FootballMatch::create([
                        'league_id' => $league->id,
                        'home_team_id' => $awayTeam->id,
                        'away_team_id' => $homeTeam->id,
                        'match_date' => Carbon::now()->addDays(rand(1, 60)),
                        'status' => 'scheduled',
                        'round' => 'Matchday ' . rand(20, 38),
                    ]);

                    // Create prediction for future matches too
                    $this->createFuturePrediction($futureMatch);
                }
            }
        }

        // ========== CHAMPIONS LEAGUE MATCHES ==========
        $uclTeams = ['Real Madrid', 'Barcelona', 'Manchester City', 'Liverpool', 'Bayern Munich', 'Inter Milan', 'PSG', 'Borussia Dortmund'];
        $uclLeague = $leagueModels['Champions League'];

        for ($i = 0; $i < count($uclTeams); $i++) {
            for ($j = $i + 1; $j < min($i + 3, count($uclTeams)); $j++) {
                $homeTeam = $teams[$uclTeams[$i]];
                $awayTeam = $teams[$uclTeams[$j]];
                $homeGoals = $this->weightedRandom([0 => 15, 1 => 30, 2 => 25, 3 => 20, 4 => 7, 5 => 3]);
                $awayGoals = $this->weightedRandom([0 => 20, 1 => 30, 2 => 25, 3 => 15, 4 => 7, 5 => 3]);
                $homeXg = max(0.1, round($homeGoals + (rand(-8, 8) / 10), 2));
                $awayXg = max(0.1, round($awayGoals + (rand(-8, 8) / 10), 2));

                $match = FootballMatch::create([
                    'league_id' => $uclLeague->id,
                    'home_team_id' => $homeTeam->id,
                    'away_team_id' => $awayTeam->id,
                    'match_date' => Carbon::now()->subDays(rand(7, 60)),
                    'status' => 'finished',
                    'home_goals' => $homeGoals,
                    'away_goals' => $awayGoals,
                    'round' => collect(['Group Stage', 'Round of 16', 'Quarter-final'])->random(),
                ]);

                $this->createMatchStats($match, $homeTeam, $awayTeam, $homeXg, $awayXg);
                $this->createMatchContext($match, ['group_stage', 'knockout', 'quarterfinal', 'semifinal']);
                $this->createPrediction($match, $homeGoals, $awayGoals);
            }
        }
    }

    private function createMatchStats($match, $homeTeam, $awayTeam, $homeXg, $awayXg): void
    {
        $homePossession = rand(35, 70);

        MatchStatistic::create([
            'match_id' => $match->id,
            'team_id' => $homeTeam->id,
            'xg' => $homeXg,
            'shots_total' => rand(6, 22),
            'shots_on_target' => rand(2, 10),
            'possession' => $homePossession,
            'corners' => rand(2, 12),
            'fouls' => rand(5, 18),
            'yellow_cards' => rand(0, 4),
            'red_cards' => rand(0, 1) > 0.9 ? 1 : 0,
            'passes_total' => rand(300, 700),
            'passes_accuracy' => round(rand(700, 920) / 10, 1),
        ]);

        MatchStatistic::create([
            'match_id' => $match->id,
            'team_id' => $awayTeam->id,
            'xg' => $awayXg,
            'shots_total' => rand(4, 18),
            'shots_on_target' => rand(1, 8),
            'possession' => 100 - $homePossession,
            'corners' => rand(1, 10),
            'fouls' => rand(6, 20),
            'yellow_cards' => rand(0, 5),
            'red_cards' => rand(0, 1) > 0.9 ? 1 : 0,
            'passes_total' => rand(250, 650),
            'passes_accuracy' => round(rand(650, 900) / 10, 1),
        ]);
    }

    private function createMatchContext($match, $importanceOptions): void
    {
        MatchContext::create([
            'match_id' => $match->id,
            'importance' => collect($importanceOptions)->random(),
            'home_streak' => rand(-3, 5),
            'away_streak' => rand(-3, 5),
            'home_injuries' => rand(0, 3),
            'away_injuries' => rand(0, 3),
            'competition_stage' => null,
        ]);
    }

    private function createPrediction($match, $actualHomeGoals, $actualAwayGoals): void
    {
        // Generate somewhat realistic predictions
        $homeWin = rand(25, 60);
        $draw = rand(15, 35);
        $awayWin = 100 - $homeWin - $draw;
        if ($awayWin < 10) {
            $awayWin = rand(10, 25);
            $homeWin = 100 - $draw - $awayWin;
        }

        $predictedResult = 'draw';
        if ($homeWin > $draw && $homeWin > $awayWin) $predictedResult = 'home';
        elseif ($awayWin > $draw) $predictedResult = 'away';

        $actualResult = 'draw';
        if ($actualHomeGoals > $actualAwayGoals) $actualResult = 'home';
        elseif ($actualHomeGoals < $actualAwayGoals) $actualResult = 'away';

        $insights = [
            "El equipo local muestra una clara ventaja en posesión y oportunidades de gol. Sus métricas de xG han sido consistentemente superiores en los últimos 5 partidos, lo que sugiere un rendimiento ofensivo sólido.",
            "Un partido muy parejo según los datos. Ambos equipos presentan métricas de eficiencia similares, aunque el visitante ha mejorado notablemente su rendimiento en corners y tiros a puerta.",
            "La ventaja de localía es determinante en este enfrentamiento. El equipo local no pierde en casa desde hace 8 jornadas y su xG acumulado en casa supera significativamente al promedio de la liga.",
            "El visitante llega en racha y con confianza alta. Sus últimos 4 partidos han sido victorias, y su tasa de conversión de goles ha alcanzado el 28%, muy por encima de su media.",
            "Partido clave para ambos equipos en la tabla. El análisis de corners sugiere que el equipo local domina en jugadas a balón parado, un factor que podría ser decisivo.",
            "Los datos predictivos muestran una ligera ventaja para el local, pero el historial de enfrentamientos directos favorece al visitante. Un empate es un resultado muy probable según el modelo.",
        ];

        Prediction::create([
            'match_id' => $match->id,
            'model_version' => 'xgb_rf_v1',
            'home_win_prob' => $homeWin,
            'draw_prob' => $draw,
            'away_win_prob' => $awayWin,
            'predicted_home_goals' => round($actualHomeGoals + (rand(-5, 5) / 10), 2),
            'predicted_away_goals' => round($actualAwayGoals + (rand(-5, 5) / 10), 2),
            'ai_insight' => collect($insights)->random(),
            'predicted_at' => $match->match_date->subHours(rand(2, 48)),
            'was_correct' => $predictedResult === $actualResult,
        ]);
    }

    private function createFuturePrediction($match): void
    {
        $homeWin = rand(25, 55);
        $draw = rand(18, 32);
        $awayWin = 100 - $homeWin - $draw;
        if ($awayWin < 10) {
            $awayWin = rand(15, 30);
            $homeWin = 100 - $draw - $awayWin;
        }

        Prediction::create([
            'match_id' => $match->id,
            'model_version' => 'xgb_rf_v1',
            'home_win_prob' => $homeWin,
            'draw_prob' => $draw,
            'away_win_prob' => $awayWin,
            'predicted_home_goals' => round(rand(5, 25) / 10, 2),
            'predicted_away_goals' => round(rand(3, 20) / 10, 2),
            'ai_insight' => 'Predicción generada por el modelo XGBoost + Random Forest. Análisis basado en forma reciente, rendimiento local/visitante, y métricas de eficiencia acumulada.',
            'predicted_at' => now(),
            'was_correct' => null,
        ]);
    }

    private function weightedRandom(array $weights): int
    {
        $sum = array_sum($weights);
        $rand = rand(1, $sum);
        foreach ($weights as $value => $weight) {
            $rand -= $weight;
            if ($rand <= 0) return $value;
        }
        return array_key_first($weights);
    }
}
