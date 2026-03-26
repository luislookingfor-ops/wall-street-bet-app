"""
Feature Engineering and Preprocessing for Football Predictions.
Handles data cleaning, normalization, and feature extraction.
"""

import numpy as np


class FeatureEngineer:
    """Extracts and engineers features from raw match statistics."""

    def build_features(self, home_stats, away_stats, context=None):
        """
        Build a feature vector from historical statistics.

        Args:
            home_stats: List of recent match statistics for the home team
            away_stats: List of recent match statistics for the away team
            context: Optional match context (importance, streaks, injuries)

        Returns:
            Dictionary of engineered features
        """
        features = {}

        # Home team features
        if home_stats:
            home_df = self._stats_to_arrays(home_stats)
            features['home_avg_xg'] = round(np.mean(home_df['xg']), 3)
            features['home_avg_shots'] = round(np.mean(home_df['shots_total']), 3)
            features['home_avg_shots_on_target'] = round(np.mean(home_df['shots_on_target']), 3)
            features['home_avg_possession'] = round(np.mean(home_df['possession']), 3)
            features['home_avg_corners'] = round(np.mean(home_df['corners']), 3)
            features['home_shot_accuracy'] = round(
                np.mean(home_df['shots_on_target']) / max(np.mean(home_df['shots_total']), 1) * 100, 3
            )
            features['home_xg_trend'] = self._calculate_trend(home_df['xg'])
            features['home_goals_scored_avg'] = round(np.mean(home_df['goals_scored']), 3)
            features['home_goals_conceded_avg'] = round(np.mean(home_df['goals_conceded']), 3)
            features['home_xg_overperformance'] = round(
                features['home_goals_scored_avg'] - features['home_avg_xg'], 3
            )
        else:
            features.update(self._default_features('home'))

        # Away team features
        if away_stats:
            away_df = self._stats_to_arrays(away_stats)
            features['away_avg_xg'] = round(np.mean(away_df['xg']), 3)
            features['away_avg_shots'] = round(np.mean(away_df['shots_total']), 3)
            features['away_avg_shots_on_target'] = round(np.mean(away_df['shots_on_target']), 3)
            features['away_avg_possession'] = round(np.mean(away_df['possession']), 3)
            features['away_avg_corners'] = round(np.mean(away_df['corners']), 3)
            features['away_shot_accuracy'] = round(
                np.mean(away_df['shots_on_target']) / max(np.mean(away_df['shots_total']), 1) * 100, 3
            )
            features['away_xg_trend'] = self._calculate_trend(away_df['xg'])
            features['away_goals_scored_avg'] = round(np.mean(away_df['goals_scored']), 3)
            features['away_goals_conceded_avg'] = round(np.mean(away_df['goals_conceded']), 3)
            features['away_xg_overperformance'] = round(
                features['away_goals_scored_avg'] - features['away_avg_xg'], 3
            )
        else:
            features.update(self._default_features('away'))

        # Relative features
        features['xg_diff'] = features['home_avg_xg'] - features['away_avg_xg']
        features['possession_diff'] = features['home_avg_possession'] - features['away_avg_possession']
        features['shots_diff'] = features['home_avg_shots'] - features['away_avg_shots']
        features['corners_diff'] = features['home_avg_corners'] - features['away_avg_corners']

        # Context features
        if context:
            importance_map = {
                'regular': 1, 'derby': 3, 'group_stage': 2, 'knockout': 4,
                'quarterfinal': 5, 'semifinal': 6, 'final': 7,
                'relegation': 4, 'title_decider': 6,
            }
            features['match_importance'] = importance_map.get(context.get('importance', 'regular'), 1)
            features['home_streak'] = int(context.get('home_streak', 0))
            features['away_streak'] = int(context.get('away_streak', 0))
            features['home_injuries'] = int(context.get('home_injuries', 0))
            features['away_injuries'] = int(context.get('away_injuries', 0))
            features['streak_diff'] = features['home_streak'] - features['away_streak']
            features['injury_diff'] = features['away_injuries'] - features['home_injuries']
        else:
            features['match_importance'] = 1
            features['home_streak'] = 0
            features['away_streak'] = 0
            features['home_injuries'] = 0
            features['away_injuries'] = 0
            features['streak_diff'] = 0
            features['injury_diff'] = 0

        # Home advantage factor
        features['home_advantage'] = 1.15  # Historical home win boost

        return features

    def heuristic_prediction(self, features):
        """
        Feature-based heuristic when no trained models are available.
        Uses a weighted combination of key features to estimate probabilities.
        """
        # Base probabilities (historical averages)
        base_home = 45.0
        base_draw = 27.0
        base_away = 28.0

        # Adjustments based on features
        xg_adjustment = features.get('xg_diff', 0) * 8
        possession_adjustment = features.get('possession_diff', 0) * 0.15
        streak_adjustment = features.get('streak_diff', 0) * 2.5
        injury_adjustment = features.get('injury_diff', 0) * 1.5
        importance_adjustment = (features.get('match_importance', 1) - 1) * 0.5

        # Apply adjustments
        home_win = base_home + xg_adjustment + possession_adjustment + streak_adjustment + injury_adjustment
        away_win = base_away - xg_adjustment - possession_adjustment - streak_adjustment - injury_adjustment
        draw = 100 - home_win - away_win

        # Normalize and clamp
        home_win = max(5, min(85, home_win))
        away_win = max(5, min(85, away_win))
        draw = max(5, min(40, draw))

        # Re-normalize to 100%
        total = home_win + draw + away_win
        home_win = round(home_win / total * 100, 2)
        draw = round(draw / total * 100, 2)
        away_win = round(100 - home_win - draw, 2)

        return home_win, draw, away_win

    def _stats_to_arrays(self, stats):
        """Convert list of stat dicts to structured arrays"""
        result = {
            'xg': [], 'shots_total': [], 'shots_on_target': [],
            'possession': [], 'corners': [], 'fouls': [],
            'goals_scored': [], 'goals_conceded': [],
        }

        for stat in stats:
            result['xg'].append(float(stat.get('xg', 0) or 0))
            result['shots_total'].append(int(stat.get('shots_total', 0) or 0))
            result['shots_on_target'].append(int(stat.get('shots_on_target', 0) or 0))
            result['possession'].append(float(stat.get('possession', 50) or 50))
            result['corners'].append(int(stat.get('corners', 0) or 0))
            result['fouls'].append(int(stat.get('fouls', 0) or 0))

            # Determine goals scored/conceded
            team_id = stat.get('team_id')
            home_team_id = stat.get('home_team_id')
            if team_id == home_team_id:
                result['goals_scored'].append(int(stat.get('home_goals', 0) or 0))
                result['goals_conceded'].append(int(stat.get('away_goals', 0) or 0))
            else:
                result['goals_scored'].append(int(stat.get('away_goals', 0) or 0))
                result['goals_conceded'].append(int(stat.get('home_goals', 0) or 0))

        return {k: np.array(v) for k, v in result.items()}

    def _calculate_trend(self, values):
        """Calculate linear trend coefficient (positive = improving)"""
        if len(values) < 2:
            return 0.0
        x = np.arange(len(values))
        coeffs = np.polyfit(x, values, 1)
        return round(float(coeffs[0]), 4)

    def _default_features(self, prefix):
        """Return default features when no historical data is available"""
        return {
            f'{prefix}_avg_xg': 1.0,
            f'{prefix}_avg_shots': 10.0,
            f'{prefix}_avg_shots_on_target': 4.0,
            f'{prefix}_avg_possession': 50.0,
            f'{prefix}_avg_corners': 5.0,
            f'{prefix}_shot_accuracy': 40.0,
            f'{prefix}_xg_trend': 0.0,
            f'{prefix}_goals_scored_avg': 1.0,
            f'{prefix}_goals_conceded_avg': 1.0,
            f'{prefix}_xg_overperformance': 0.0,
        }
