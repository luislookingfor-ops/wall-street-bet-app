"""
Generate AI-powered narrative insights for matches using OpenAI.
Called after predictions to create human-readable analysis text.

Usage:
    python generate_insights.py --match_id 1 --db_host 127.0.0.1 ...
"""

import argparse
import json
import os
import sys

try:
    import pymysql
    pymysql.install_as_MySQLdb()
except ImportError:
    pass


def generate_insight(match_data, home_stats, away_stats, prediction, context=None):
    """Generate a narrative insight using OpenAI API"""
    api_key = os.environ.get('OPENAI_API_KEY', '')

    if not api_key:
        return generate_fallback_insight(match_data, home_stats, away_stats, prediction)

    try:
        from openai import OpenAI
        client = OpenAI(api_key=api_key)

        prompt = f"""Eres un analista de fútbol experto. Genera un análisis breve (3-4 oraciones) en español
sobre el siguiente partido de fútbol basándote en los datos estadísticos y la predicción del modelo.

Partido: {match_data['home_team_name']} vs {match_data['away_team_name']}
Liga: {match_data['league_name']}
Predicción: Local {prediction['home_win_prob']}% | Empate {prediction['draw_prob']}% | Visitante {prediction['away_win_prob']}%
Goles predichos: {prediction['predicted_home_goals']} - {prediction['predicted_away_goals']}

Estadísticas promedio del equipo local (últimos partidos):
- xG: {home_stats.get('avg_xg', 'N/A')}
- Posesión: {home_stats.get('avg_possession', 'N/A')}%
- Tiros a puerta: {home_stats.get('avg_shots_on_target', 'N/A')}

Estadísticas promedio del equipo visitante (últimos partidos):
- xG: {away_stats.get('avg_xg', 'N/A')}
- Posesión: {away_stats.get('avg_possession', 'N/A')}%
- Tiros a puerta: {away_stats.get('avg_shots_on_target', 'N/A')}

{f"Contexto: Importancia={context.get('importance', 'regular')}, Racha local={context.get('home_streak', 0)}, Racha visitante={context.get('away_streak', 0)}" if context else ""}

Genera un análisis conciso, profesional y basado en datos. No uses emojis."""

        response = client.chat.completions.create(
            model="gpt-4o-mini",
            messages=[{"role": "user", "content": prompt}],
            max_tokens=300,
            temperature=0.7,
        )

        return response.choices[0].message.content.strip()

    except Exception as e:
        return generate_fallback_insight(match_data, home_stats, away_stats, prediction)


def generate_fallback_insight(match_data, home_stats, away_stats, prediction):
    """Generate a template-based insight when OpenAI is not available"""
    home = match_data['home_team_name']
    away = match_data['away_team_name']

    home_xg = home_stats.get('avg_xg', 1.0)
    away_xg = away_stats.get('avg_xg', 1.0)

    if prediction['home_win_prob'] > prediction['away_win_prob']:
        dominant = home
        prob = prediction['home_win_prob']
        insight = f"{home} presenta una clara ventaja según el modelo predictivo con un {prob}% de probabilidad de victoria. "
    elif prediction['away_win_prob'] > prediction['home_win_prob']:
        dominant = away
        prob = prediction['away_win_prob']
        insight = f"{away} se perfila como favorito con un {prob}% de probabilidad de victoria según el análisis. "
    else:
        insight = f"Un partido muy igualado según las métricas. Los datos sugieren un empate como resultado más probable. "

    if home_xg > away_xg:
        insight += f"El xG promedio de {home} ({home_xg}) superior al de {away} ({away_xg}) indica mayor capacidad ofensiva. "
    else:
        insight += f"El xG promedio de {away} ({away_xg}) superior al de {home} ({home_xg}) muestra un mejor rendimiento ofensivo del visitante. "

    insight += f"Se esperan aproximadamente {prediction['predicted_home_goals']} - {prediction['predicted_away_goals']} goles según el modelo XGBoost + Random Forest."

    return insight


def main():
    parser = argparse.ArgumentParser(description='Generate AI Match Insights')
    parser.add_argument('--match_id', type=int, required=True)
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
        with conn.cursor() as cursor:
            # Get match info
            cursor.execute("""
                SELECT m.*, l.name as league_name,
                       ht.name as home_team_name, at.name as away_team_name
                FROM matches m
                JOIN leagues l ON m.league_id = l.id
                JOIN teams ht ON m.home_team_id = ht.id
                JOIN teams at ON m.away_team_id = at.id
                WHERE m.id = %s
            """, (args.match_id,))
            match = cursor.fetchone()

            if not match:
                print(json.dumps({"error": "Match not found"}))
                sys.exit(1)

            # Get avg stats
            cursor.execute("""
                SELECT AVG(xg) as avg_xg, AVG(shots_on_target) as avg_shots_on_target,
                       AVG(possession) as avg_possession
                FROM match_statistics WHERE team_id = %s
            """, (match['home_team_id'],))
            home_stats = cursor.fetchone() or {}

            cursor.execute("""
                SELECT AVG(xg) as avg_xg, AVG(shots_on_target) as avg_shots_on_target,
                       AVG(possession) as avg_possession
                FROM match_statistics WHERE team_id = %s
            """, (match['away_team_id'],))
            away_stats = cursor.fetchone() or {}

            # Get prediction
            cursor.execute("SELECT * FROM predictions WHERE match_id = %s", (args.match_id,))
            prediction = cursor.fetchone()

            if not prediction:
                print(json.dumps({"error": "No prediction found for this match"}))
                sys.exit(1)

            # Get context
            cursor.execute("SELECT * FROM match_contexts WHERE match_id = %s", (args.match_id,))
            context = cursor.fetchone()

            # Generate insight
            insight = generate_insight(match, home_stats, away_stats, prediction, context)

            # Store insight
            cursor.execute(
                "UPDATE predictions SET ai_insight = %s WHERE match_id = %s",
                (insight, args.match_id)
            )
            conn.commit()

            print(json.dumps({"insight": insight, "match_id": args.match_id}))

    finally:
        conn.close()


if __name__ == '__main__':
    main()
