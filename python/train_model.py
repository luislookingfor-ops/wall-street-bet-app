"""
Model Training Script for Football Predictions.
Trains XGBoost and Random Forest classifiers on historical match data.

Usage:
    python train_model.py --db_host 127.0.0.1 --db_name football_dashboard --db_user root
"""

import argparse
import json
import os
import sys
import numpy as np
import pandas as pd

try:
    import pymysql
    pymysql.install_as_MySQLdb()
except ImportError:
    pass

from sklearn.model_selection import train_test_split, cross_val_score
from sklearn.metrics import classification_report, accuracy_score
from preprocessing import FeatureEngineer


def get_training_data(conn):
    """Fetch all finished matches with statistics for training"""
    cursor = conn.cursor()

    cursor.execute("""
        SELECT m.id, m.home_team_id, m.away_team_id,
               m.home_goals, m.away_goals, m.league_id,
               l.type as league_type
        FROM matches m
        JOIN leagues l ON m.league_id = l.id
        WHERE m.status = 'finished'
        ORDER BY m.match_date ASC
    """)
    matches = cursor.fetchall()

    print(f"Found {len(matches)} finished matches for training")

    fe = FeatureEngineer()
    X = []
    y = []

    for match in matches:
        match_id = match['id']
        home_team_id = match['home_team_id']
        away_team_id = match['away_team_id']

        # Get stats for this match's teams
        cursor.execute("""
            SELECT ms.*, m2.home_team_id, m2.away_team_id, m2.home_goals, m2.away_goals
            FROM match_statistics ms
            JOIN matches m2 ON ms.match_id = m2.id
            WHERE ms.team_id = %s AND m2.status = 'finished'
              AND m2.match_date < (SELECT match_date FROM matches WHERE id = %s)
            ORDER BY m2.match_date DESC
            LIMIT 10
        """, (home_team_id, match_id))
        home_stats = cursor.fetchall()

        cursor.execute("""
            SELECT ms.*, m2.home_team_id, m2.away_team_id, m2.home_goals, m2.away_goals
            FROM match_statistics ms
            JOIN matches m2 ON ms.match_id = m2.id
            WHERE ms.team_id = %s AND m2.status = 'finished'
              AND m2.match_date < (SELECT match_date FROM matches WHERE id = %s)
            ORDER BY m2.match_date DESC
            LIMIT 10
        """, (away_team_id, match_id))
        away_stats = cursor.fetchall()

        if len(home_stats) < 3 or len(away_stats) < 3:
            continue  # Not enough historical data

        cursor.execute("SELECT * FROM match_contexts WHERE match_id = %s", (match_id,))
        context = cursor.fetchone()

        # Build features
        features = fe.build_features(home_stats, away_stats, context)
        feature_values = list(features.values())
        X.append(feature_values)

        # Determine outcome (0=home, 1=draw, 2=away)
        if match['home_goals'] > match['away_goals']:
            y.append(0)
        elif match['home_goals'] == match['away_goals']:
            y.append(1)
        else:
            y.append(2)

    return np.array(X), np.array(y), list(features.keys())


def train_models(X, y, feature_names):
    """Train XGBoost and Random Forest models"""
    import xgboost as xgb
    from sklearn.ensemble import RandomForestClassifier
    import joblib

    print(f"\nTraining with {len(X)} samples, {len(feature_names)} features")
    print(f"Class distribution: Home={sum(y==0)}, Draw={sum(y==1)}, Away={sum(y==2)}")

    # Split data
    X_train, X_test, y_train, y_test = train_test_split(
        X, y, test_size=0.2, random_state=42, stratify=y
    )

    # === XGBoost ===
    xgb_model = xgb.XGBClassifier(
        n_estimators=200,
        max_depth=6,
        learning_rate=0.05,
        subsample=0.8,
        colsample_bytree=0.8,
        objective='multi:softprob',
        num_class=3,
        eval_metric='mlogloss',
        random_state=42,
        use_label_encoder=False,
    )

    xgb_model.fit(
        X_train, y_train,
        eval_set=[(X_test, y_test)],
        verbose=False,
    )

    xgb_preds = xgb_model.predict(X_test)
    xgb_accuracy = accuracy_score(y_test, xgb_preds)
    print(f"\nXGBoost Accuracy: {xgb_accuracy:.4f}")
    print(classification_report(y_test, xgb_preds, target_names=['Home', 'Draw', 'Away']))

    # Cross-validation
    xgb_cv = cross_val_score(xgb_model, X, y, cv=5, scoring='accuracy')
    print(f"XGBoost CV Accuracy: {xgb_cv.mean():.4f} (+/- {xgb_cv.std():.4f})")

    # === Random Forest ===
    rf_model = RandomForestClassifier(
        n_estimators=300,
        max_depth=10,
        min_samples_split=5,
        min_samples_leaf=2,
        random_state=42,
        n_jobs=-1,
    )

    rf_model.fit(X_train, y_train)
    rf_preds = rf_model.predict(X_test)
    rf_accuracy = accuracy_score(y_test, rf_preds)
    print(f"\nRandom Forest Accuracy: {rf_accuracy:.4f}")
    print(classification_report(y_test, rf_preds, target_names=['Home', 'Draw', 'Away']))

    rf_cv = cross_val_score(rf_model, X, y, cv=5, scoring='accuracy')
    print(f"Random Forest CV Accuracy: {rf_cv.mean():.4f} (+/- {rf_cv.std():.4f})")

    # === Feature Importance ===
    print("\nTop 10 Feature Importances (XGBoost):")
    importances = xgb_model.feature_importances_
    indices = np.argsort(importances)[::-1][:10]
    for i in indices:
        if i < len(feature_names):
            print(f"  {feature_names[i]}: {importances[i]:.4f}")

    # === Save Models ===
    model_dir = os.path.join(os.path.dirname(os.path.abspath(__file__)), 'models')
    os.makedirs(model_dir, exist_ok=True)

    joblib.dump(xgb_model, os.path.join(model_dir, 'xgb_model.joblib'))
    joblib.dump(rf_model, os.path.join(model_dir, 'rf_model.joblib'))
    joblib.dump(feature_names, os.path.join(model_dir, 'feature_names.joblib'))

    print(f"\nModels saved to {model_dir}/")

    return {
        'xgb_accuracy': float(xgb_accuracy),
        'rf_accuracy': float(rf_accuracy),
        'xgb_cv_mean': float(xgb_cv.mean()),
        'rf_cv_mean': float(rf_cv.mean()),
        'training_samples': len(X),
        'features': len(feature_names),
    }


def main():
    parser = argparse.ArgumentParser(description='Train Football Prediction Models')
    parser.add_argument('--db_host', default='127.0.0.1')
    parser.add_argument('--db_name', default='football_dashboard')
    parser.add_argument('--db_user', default='root')
    parser.add_argument('--db_pass', default='')
    parser.add_argument('--db_port', default='3306')

    args = parser.parse_args()

    import pymysql
    conn = pymysql.connect(
        host=args.db_host,
        database=args.db_name,
        user=args.db_user,
        password=args.db_pass,
        port=int(args.db_port),
        cursorclass=pymysql.cursors.DictCursor,
    )

    try:
        X, y, feature_names = get_training_data(conn)

        if len(X) < 5:
            print("Not enough training data. Need at least 5 matches with sufficient history.")
            sys.exit(1)

        results = train_models(X, y, feature_names)
        print(f"\n✅ Training Complete!")
        print(json.dumps(results, indent=2))

    finally:
        conn.close()


if __name__ == '__main__':
    main()
