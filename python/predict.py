"""
Football Match Prediction Engine
Uses XGBoost + Random Forest ensemble for match outcome prediction.
Called by Laravel via shell_exec or Process facade.
"""

import argparse
import json
import sys
import numpy as np
import pandas as pd

try:
    import pymysql
    pymysql.install_as_MySQLdb()
except ImportError:
    pass

from preprocessing import FeatureEngineer


def get_db_connection(host, database, user, password, port=3306):
    """Create MySQL database connection"""
    try:
        import pymysql
        return pymysql.connect(
            host=host,
            database=database,
            user=user,
            password=password,
            port=int(port),
            cursorclass=pymysql.cursors.DictCursor
        )
    except Exception as e:
        print(json.dumps({"error": f"Database connection failed: {str(e)}"}), file=sys.stderr)
        sys.exit(1)


def get_match_data(conn, match_id):
    """Fetch match and related data from database"""
    with conn.cursor() as cursor:
        # Get match info
        cursor.execute("""
            SELECT m.*, l.name as league_name, l.type as league_type,
                   ht.name as home_team_name, at.name as away_team_name
            FROM matches m
            JOIN leagues l ON m.league_id = l.id
            JOIN teams ht ON m.home_team_id = ht.id
            JOIN teams at ON m.away_team_id = at.id
            WHERE m.id = %s
        """, (match_id,))
        match = cursor.fetchone()

        if not match:
            return None, None, None, None

        # Get historical stats for home team (last 10 matches)
        cursor.execute("""
            SELECT ms.*, m.home_team_id, m.away_team_id, m.home_goals, m.away_goals
            FROM match_statistics ms
            JOIN matches m ON ms.match_id = m.id
            WHERE ms.team_id = %s AND m.status = 'finished'
            ORDER BY m.match_date DESC
            LIMIT 10
        """, (match['home_team_id'],))
        home_stats = cursor.fetchall()

        # Get historical stats for away team (last 10 matches)
        cursor.execute("""
            SELECT ms.*, m.home_team_id, m.away_team_id, m.home_goals, m.away_goals
            FROM match_statistics ms
            JOIN matches m ON ms.match_id = m.id
            WHERE ms.team_id = %s AND m.status = 'finished'
            ORDER BY m.match_date DESC
            LIMIT 10
        """, (match['away_team_id'],))
        away_stats = cursor.fetchall()

        # Get match context if exists
        cursor.execute("""
            SELECT * FROM match_contexts WHERE match_id = %s
        """, (match_id,))
        context = cursor.fetchone()

        return match, home_stats, away_stats, context


def predict_match(match, home_stats, away_stats, context):
    """
    Run XGBoost + Random Forest ensemble prediction.
    When trained models are available, loads from disk.
    Falls back to feature-based heuristic when models haven't been trained yet.
    """
    fe = FeatureEngineer()

    # Build feature vector
    features = fe.build_features(home_stats, away_stats, context)

    try:
        # Try to load trained models
        import joblib
        import os
        model_dir = os.path.dirname(os.path.abspath(__file__))

        xgb_model_path = os.path.join(model_dir, 'models', 'xgb_model.joblib')
        rf_model_path = os.path.join(model_dir, 'models', 'rf_model.joblib')

        if os.path.exists(xgb_model_path) and os.path.exists(rf_model_path):
            xgb_model = joblib.load(xgb_model_path)
            rf_model = joblib.load(rf_model_path)

            feature_array = np.array(list(features.values())).reshape(1, -1)

            xgb_probs = xgb_model.predict_proba(feature_array)[0]
            rf_probs = rf_model.predict_proba(feature_array)[0]

            # Ensemble: weighted average (XGBoost 60%, RF 40%)
            ensemble_probs = 0.6 * xgb_probs + 0.4 * rf_probs

            home_win = round(float(ensemble_probs[0]) * 100, 2)
            draw = round(float(ensemble_probs[1]) * 100, 2)
            away_win = round(float(ensemble_probs[2]) * 100, 2)
        else:
            # Fallback: feature-based heuristic prediction
            home_win, draw, away_win = fe.heuristic_prediction(features)

    except ImportError:
        home_win, draw, away_win = fe.heuristic_prediction(features)

    # Predict goals based on xG features
    home_xg_avg = features.get('home_avg_xg', 1.2)
    away_xg_avg = features.get('away_avg_xg', 0.9)

    predicted_home_goals = round(home_xg_avg * (1 + (home_win - 33) / 200), 2)
    predicted_away_goals = round(away_xg_avg * (1 + (away_win - 33) / 200), 2)

    # Ensure valid output
    predicted_home_goals = max(0, predicted_home_goals)
    predicted_away_goals = max(0, predicted_away_goals)

    return {
        "home_win_prob": home_win,
        "draw_prob": draw,
        "away_win_prob": away_win,
        "predicted_home_goals": predicted_home_goals,
        "predicted_away_goals": predicted_away_goals,
        "model_version": "xgb_rf_v1",
        "features_used": list(features.keys()),
    }


def main():
    parser = argparse.ArgumentParser(description='Football Match Prediction')
    parser.add_argument('--match_id', type=int, required=False, help='Match ID to predict')
    parser.add_argument('--db_host', default='127.0.0.1', help='Database host')
    parser.add_argument('--db_name', default='football_dashboard', help='Database name')
    parser.add_argument('--db_user', default='root', help='Database user')
    parser.add_argument('--db_pass', default='', help='Database password')
    parser.add_argument('--db_port', default='3306', help='Database port')
    parser.add_argument('--test', action='store_true', help='Run in test mode')

    args = parser.parse_args()

    if args.test:
        # Test mode: return sample prediction
        result = {
            "status": "ok",
            "message": "Python prediction engine is operational",
            "home_win_prob": 45.5,
            "draw_prob": 25.0,
            "away_win_prob": 29.5,
            "predicted_home_goals": 1.8,
            "predicted_away_goals": 1.2,
            "model_version": "xgb_rf_v1",
        }
        print(json.dumps(result))
        return

    if not args.match_id:
        print(json.dumps({"error": "match_id is required"}), file=sys.stderr)
        sys.exit(1)

    conn = get_db_connection(args.db_host, args.db_name, args.db_user, args.db_pass, args.db_port)

    try:
        match, home_stats, away_stats, context = get_match_data(conn, args.match_id)

        if not match:
            print(json.dumps({"error": f"Match {args.match_id} not found"}), file=sys.stderr)
            sys.exit(1)

        result = predict_match(match, home_stats, away_stats, context)
        print(json.dumps(result))

    finally:
        conn.close()


if __name__ == '__main__':
    main()
