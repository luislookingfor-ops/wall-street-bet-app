import DashboardLayout from '../../Layouts/DashboardLayout';
import { Head } from '@inertiajs/react';
import { PieChart, Pie, Cell, ResponsiveContainer } from 'recharts';

function getTeamColor(name, isHome) {
    if (name === 'Hamburg SV') return '#27348b';
    if (name === 'Bayer Leverkusen') return isHome ? '#e32221' : '#1e293b';
    if (name === 'Arsenal') return '#1e293b';
    if (name === 'Chelsea') return '#034694';
    if (name === 'Tottenham Hotspur' || name === 'Tottenham') return '#132257';
    if (name === 'Manchester City') return '#6cabdd';
    if (name === 'Real Madrid') return '#1e293b';
    if (name === 'FC Porto') return '#00428c';
    if (isHome) return '#e32221'; 
    return '#3f3f46';
}

function StatBarRow({ label, home, away, homeColor, awayColor, maxVal, homeEff, awayEff }) {
    const homeVal = home || 0;
    const awayVal = away || 0;
    const max = maxVal || Math.max(homeVal + awayVal, 10);
    const homePercent = max === 0 ? 0 : (homeVal / max) * 100;
    const awayPercent = max === 0 ? 0 : (awayVal / max) * 100;

    return (
        <div className="grid grid-cols-[1fr_100px_1fr] md:grid-cols-[1fr_120px_1fr] items-center py-4 border-b border-gray-100 last:border-0 relative mt-4">
            {/* Home Side */}
            <div className="flex flex-col w-full pr-4 md:pr-6 relative">
                <div className="flex items-baseline gap-2 absolute -top-4 left-0">
                    <span className="text-xl font-black text-gray-900">{homeVal}</span>
                    {homeEff > 0 && (
                        <span className="text-[9px] font-bold text-indigo-500 bg-indigo-500/10 px-1.5 py-0.5 rounded-full border border-indigo-500/20">
                            Efec: {Math.round(homeEff)}%
                        </span>
                    )}
                </div>
                <div className="h-2 w-full bg-gray-200 rounded-full overflow-hidden mt-2 flex justify-start">
                    <div className="h-full rounded-full transition-all duration-1000 ease-out" style={{ width: `${Math.min(100, homePercent)}%`, backgroundColor: homeColor }} />
                </div>
            </div>

            {/* Label */}
            <div className="text-center text-[10px] md:text-xs font-semibold text-gray-400 capitalize md:uppercase mt-1">
                {label}
            </div>

            {/* Away Side */}
            <div className="flex flex-col w-full pl-4 md:pl-6 relative">
                <div className="flex items-baseline gap-2 absolute -top-4 right-0">
                    {awayEff > 0 && (
                        <span className="text-[9px] font-bold text-red-500 bg-red-500/10 px-1.5 py-0.5 rounded-full border border-red-500/20">
                            Efec: {Math.round(awayEff)}%
                        </span>
                    )}
                    <span className="text-xl font-black text-gray-900">{awayVal}</span>
                </div>
                <div className="h-2 w-full bg-gray-200 rounded-full overflow-hidden mt-2 flex justify-start">
                    <div className="h-full rounded-full transition-all duration-1000 ease-out" style={{ width: `${Math.min(100, awayPercent)}%`, backgroundColor: awayColor }} />
                </div>
            </div>
        </div>
    );
}

export default function MatchShow({ match }) {
    if (!match) return <DashboardLayout title="Error"><div className="p-8 text-center text-gray-500">Partido no encontrado.</div></DashboardLayout>;

    const isScheduled = match.status === 'scheduled';
    const prediction = match.prediction || {};

    const homeStats = isScheduled ? {
        possession: prediction.predicted_possession_home || 50,
        shots_on_target: prediction.predicted_shots_on_target_home || 0,
        shots_total: prediction.predicted_shots_total_home || 0,
        fouls: prediction.predicted_fouls_home || 0,
        yellow_cards: prediction.predicted_yellow_cards_home || 0,
        red_cards: prediction.predicted_red_cards_home || 0,
        corners: prediction.predicted_corners_home || 0,
        saves: prediction.predicted_saves_home || 0,
    } : ((match.statistics || []).find(s => s.team_id === match.home_team_id) || {});

    const awayStats = isScheduled ? {
        possession: prediction.predicted_possession_away || 50,
        shots_on_target: prediction.predicted_shots_on_target_away || 0,
        shots_total: prediction.predicted_shots_total_away || 0,
        fouls: prediction.predicted_fouls_away || 0,
        yellow_cards: prediction.predicted_yellow_cards_away || 0,
        red_cards: prediction.predicted_red_cards_away || 0,
        corners: prediction.predicted_corners_away || 0,
        saves: prediction.predicted_saves_away || 0,
    } : ((match.statistics || []).find(s => s.team_id === match.away_team_id) || {});
    
    const homeColor = getTeamColor(match.home_team?.name, true);
    const awayColor = getTeamColor(match.away_team?.name, false);

    const possessionData = [
        { name: 'Home', value: parseFloat(homeStats.possession || 50) },
        { name: 'Away', value: parseFloat(awayStats.possession || 50) },
    ];

    let scorers = [];
    if (typeof match.scorers === 'string') {
        try {
            scorers = JSON.parse(match.scorers);
            if (typeof scorers === 'string') scorers = JSON.parse(scorers); // Handle double encode
        } catch (e) {
            scorers = [];
        }
    } else if (Array.isArray(match.scorers)) {
        scorers = match.scorers;
    }

    const homeScorers = scorers.filter(s => s.team === 'home');
    const awayScorers = scorers.filter(s => s.team === 'away');

    return (
        <DashboardLayout title={`${match.home_team?.name} vs ${match.away_team?.name}`}>
            <Head title={`${match.home_team?.name} vs ${match.away_team?.name}`} />

            <div className="w-full min-h-screen bg-[#f3f4f6]" style={{ fontFamily: 'sans-serif' }}>
                {/* Header Section */}
                <div className="bg-white shadow-sm border-b border-gray-200 pb-2">
                    <div className="text-center py-2 text-[11px] font-semibold text-gray-500 uppercase tracking-wide border-b border-gray-100">
                        {match.league?.season || '2025-26'} {match.league?.name || 'Liga'}, {match.round || 'Jornada'}
                    </div>
                    
                    <div className="max-w-7xl mx-auto px-4 py-8 relative">
                        {/* Background light gradient hinting colors */}
                        <div className="absolute inset-0 opacity-10 pointer-events-none" style={{
                            background: `linear-gradient(90deg, ${homeColor} 0%, transparent 20%, transparent 80%, ${awayColor} 100%)`
                        }}></div>

                        <div className="flex items-center justify-between relative z-10 w-full md:w-4/5 mx-auto">
                            {/* Home Team */}
                            <div className="flex flex-col md:flex-row items-center justify-center md:justify-end flex-1 gap-4 md:gap-6">
                                {match.home_team?.logo_url ? (
                                    <img src={match.home_team.logo_url} className="w-16 h-16 md:w-20 md:h-20 object-contain drop-shadow-md opacity-90" alt="" />
                                ) : <div className="w-16 h-16 md:w-20 md:h-20 bg-gray-100 rounded-full flex items-center justify-center font-bold text-gray-400">{match.home_team?.short_name || 'HOME'}</div>}
                                <div className="text-center md:text-right hidden md:block">
                                    <h2 className="text-lg md:text-xl font-bold text-gray-900 tracking-tight">{match.home_team?.name}</h2>
                                    <p className="text-[11px] text-gray-500 font-medium">12-4-7, 40 PTS</p>
                                </div>
                            </div>

                            {/* Score */}
                            <div className="flex items-center justify-center gap-6 md:gap-8 px-4 md:px-12 shrink-0">
                                <span className="text-5xl md:text-6xl font-black text-gray-900">
                                    {match.home_goals ?? (isScheduled ? Math.round(prediction.predicted_home_goals) : '-')}
                                </span>
                                <div className="flex flex-col items-center justify-center">
                                    <span className="text-lg md:text-xl font-bold text-gray-400">
                                        {isScheduled ? 'VS' : 'F'}
                                    </span>
                                </div>
                                <span className="text-5xl md:text-6xl font-black text-gray-900">
                                    {match.away_goals ?? (isScheduled ? Math.round(prediction.predicted_away_goals) : '-')}
                                </span>
                            </div>

                            {/* Away Team */}
                            <div className="flex flex-col md:flex-row-reverse items-center justify-center md:justify-start flex-1 gap-4 md:gap-6">
                                {match.away_team?.logo_url ? (
                                    <img src={match.away_team.logo_url} className="w-16 h-16 md:w-20 md:h-20 object-contain drop-shadow-md opacity-90" alt="" />
                                ) : <div className="w-16 h-16 md:w-20 md:h-20 bg-gray-100 rounded-full flex items-center justify-center font-bold text-gray-400">{match.away_team?.short_name || 'AWAY'}</div>}
                                <div className="text-center md:text-left hidden md:block">
                                    <h2 className="text-lg md:text-xl font-bold text-gray-900 tracking-tight">{match.away_team?.name}</h2>
                                    <p className="text-[11px] text-gray-500 font-medium">5-8-11, 23 PTS</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Scorers */}
                    <div className="max-w-4xl mx-auto border-t border-gray-100 flex flex-col md:flex-row justify-center text-[12px] text-gray-600 font-medium">
                        <div className="flex-1 text-center md:text-right py-3 md:pr-8 flex flex-wrap justify-center md:justify-end gap-x-4 gap-y-1">
                            {homeScorers.map((s, i) => (
                                <span key={i} className="flex items-center gap-1">
                                    {s.name} - {s.minute}' {s.is_red_card ? '🟥' : '⚽'}
                                </span>
                            ))}
                        </div>
                        <div className="flex-1 text-center md:text-left py-3 md:pl-8 flex flex-wrap justify-center md:justify-start gap-x-4 gap-y-1 md:border-l border-gray-100">
                            {awayScorers.map((s, i) => (
                                <span key={i} className="flex items-center gap-1">
                                    {s.is_red_card ? '🟥' : '⚽'} {s.name} - {s.minute}'
                                </span>
                            ))}
                        </div>
                    </div>
                </div>

                <div className="bg-white border-b border-gray-200">
                    <div className="max-w-7xl mx-auto px-4 py-2 flex items-center justify-between">
                        <span className="text-[11px] font-bold text-gray-500 uppercase">Estadísticas del partido</span>
                        {isScheduled && (
                            <span className="px-2 py-0.5 bg-indigo-500 text-white text-[10px] font-bold rounded uppercase animate-pulse">
                                Predicción de IA
                            </span>
                        )}
                    </div>
                </div>

                {/* Main Content Area */}
                <div className="max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
                    
                    {/* Left: Stats */}
                    <div className="lg:col-span-8 bg-white shadow-sm border border-gray-200 px-6 py-8 rounded-sm">
                        
                        {/* Small Logos Header */}
                        <div className="flex justify-between items-center mb-6 border-b border-gray-100 pb-3">
                            <div className="flex items-center gap-3">
                                {match.home_team?.logo_url ? <img src={match.home_team.logo_url} className="w-8 h-8 object-contain" /> : <div className="w-8 h-8 bg-gray-200 rounded-full" />}
                                <span className="text-xs font-bold text-gray-700">{match.home_team?.short_name || match.home_team?.name?.substring(0,3).toUpperCase()}</span>
                            </div>
                            <div className="flex items-center gap-3">
                                <span className="text-xs font-bold text-gray-700">{match.away_team?.short_name || match.away_team?.name?.substring(0,3).toUpperCase()}</span>
                                {match.away_team?.logo_url ? <img src={match.away_team.logo_url} className="w-8 h-8 object-contain" /> : <div className="w-8 h-8 bg-gray-200 rounded-full" />}
                            </div>
                        </div>

                        {/* Possession Donut */}
                        <div className="text-center mb-10 mt-6">
                            <p className="text-[11px] font-medium text-gray-500 mb-2">Possession</p>
                            <div className="flex items-center justify-center gap-6 md:gap-12">
                                <span className="text-2xl font-black text-gray-900">{homeStats.possession || 50}%</span>
                                
                                <div className="relative w-40 h-40">
                                    <ResponsiveContainer width="100%" height="100%">
                                        <PieChart>
                                            <Pie
                                                data={possessionData}
                                                cx="50%" cy="50%"
                                                innerRadius={50}
                                                outerRadius={75}
                                                paddingAngle={4}
                                                dataKey="value"
                                                startAngle={90}
                                                endAngle={450}
                                                stroke="none"
                                            >
                                                <Cell fill={homeColor} />
                                                <Cell fill={awayColor} />
                                            </Pie>
                                        </PieChart>
                                    </ResponsiveContainer>
                                    {/* Logos inside donut */}
                                    <div className="absolute inset-0 flex items-center justify-center gap-3">
                                        {match.home_team?.logo_url ? <img src={match.home_team.logo_url} className="w-7 h-7 object-contain" /> : <div className="w-7 h-7 bg-gray-200 rounded-full" />}
                                        <div className="w-px h-8 bg-gray-200"></div>
                                        {match.away_team?.logo_url ? <img src={match.away_team.logo_url} className="w-7 h-7 object-contain" /> : <div className="w-7 h-7 bg-gray-200 rounded-full" />}
                                    </div>
                                </div>
                                
                                <span className="text-2xl font-black text-gray-900">{awayStats.possession || 50}%</span>
                            </div>
                        </div>

                        {/* Stat Bars */}
                        <div className="mt-8 px-2 md:px-0">
                            <StatBarRow 
                                label="Goles (Efectividad xG)" 
                                home={isScheduled ? Math.round(prediction.predicted_home_goals) : match.home_goals} 
                                away={isScheduled ? Math.round(prediction.predicted_away_goals) : match.away_goals} 
                                homeColor={homeColor} awayColor={awayColor} maxVal={5}
                                homeEff={prediction.goals_effectiveness_home}
                                awayEff={prediction.goals_effectiveness_away}
                            />
                            <StatBarRow 
                                label="Tiros a gol" 
                                home={homeStats.shots_on_target} away={awayStats.shots_on_target} 
                                homeColor={homeColor} awayColor={awayColor} maxVal={20} 
                            />
                            <StatBarRow 
                                label="Tiros realizado" 
                                home={isScheduled ? prediction?.predicted_shots_total_home : (homeStats.shots_total || 0)} 
                                away={isScheduled ? prediction?.predicted_shots_total_away : (awayStats.shots_total || 0)} 
                                homeColor={homeColor} awayColor={awayColor} maxVal={30} 
                            />
                            <StatBarRow 
                                label="Tarjetas (Efectividad)" 
                                home={homeStats.yellow_cards} away={awayStats.yellow_cards} 
                                homeColor={homeColor} awayColor={awayColor} maxVal={10}
                                homeEff={prediction.cards_effectiveness_home}
                                awayEff={prediction.cards_effectiveness_away}
                            />
                            <StatBarRow 
                                label="Tiros de Esquina (Efectividad)" 
                                home={homeStats.corners} away={awayStats.corners} 
                                homeColor={homeColor} awayColor={awayColor} maxVal={15}
                                homeEff={prediction.corners_effectiveness_home}
                                awayEff={prediction.corners_effectiveness_away}
                            />
                            <StatBarRow label="Faltas" home={homeStats.fouls} away={awayStats.fouls} homeColor={homeColor} awayColor={awayColor} maxVal={30} />
                            <StatBarRow label="Salvadas" home={homeStats.saves} away={awayStats.saves} homeColor={homeColor} awayColor={awayColor} maxVal={15} />
                        </div>
                    </div>

                    {/* Right: Sidebar */}
                    <div className="lg:col-span-4 space-y-6">
                        
                        {/* Video Highlights */}
                        <div className="bg-white shadow-sm border border-gray-200 rounded-sm overflow-hidden pb-4">
                            <div className="aspect-video bg-black relative flex items-center justify-center group cursor-pointer">
                                <img src="https://images.unsplash.com/photo-1518091043644-c1d44570a2c9?q=80&w=800&auto=format&fit=crop" className="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity" />
                                <div className="absolute">
                                    <div className="w-12 h-12 bg-white/20 backdrop-blur border border-white/40 flex items-center justify-center rounded-sm hover:scale-105 transition-transform">
                                        <span className="text-white text-xl ml-1">▶</span>
                                    </div>
                                </div>
                                <div className="absolute bottom-3 right-3 px-2 py-0.5 bg-black/80 text-white text-[10px] font-medium rounded-sm">
                                    5:15
                                </div>
                            </div>
                            <div className="p-5 flex flex-col gap-1 border-b border-gray-100 cursor-pointer group">
                                <div className="flex items-start gap-2">
                                    <span className="text-gray-900 group-hover:text-blue-600 mt-0.5 text-xs">▶</span>
                                    <h4 className="text-sm font-bold text-blue-600 leading-tight pr-4">
                                        ¡A mano en la ida de octavos! {match.home_team?.name} y {match.away_team?.name} igualaron
                                    </h4>
                                </div>
                                <p className="text-[11px] text-red-600 font-bold mt-1 italic ml-5">Reproduciendo ahora • 5:34</p>
                            </div>
                            <div className="px-5 py-4 flex flex-col gap-1 cursor-pointer group hover:bg-gray-50 border-b border-gray-100">
                                <div className="flex items-start gap-2">
                                    <span className="text-gray-900 mt-0.5 group-hover:text-blue-600 text-xs">▶</span>
                                    <h4 className="text-[13px] font-bold text-gray-900 group-hover:text-blue-600 leading-tight">
                                        ¡Ley del ex para el empate al final! Havertz puso el {match.home_goals}-{match.away_goals}!
                                    </h4>
                                </div>
                                <p className="text-[11px] text-gray-500 mt-1 ml-5">1:46</p>
                            </div>
                        </div>

                        {/* Informacion del partido */}
                        <div className="bg-white shadow-sm border border-gray-200 rounded-sm p-6">
                            <h3 className="text-[14px] font-bold text-gray-900 mb-4 pb-3 border-b border-gray-100">Información del partido</h3>
                            <div className="space-y-4 text-[13px] text-gray-500 font-medium">
                                <div>
                                    <p className="text-gray-700">{match.venue_name || 'Estadio'}</p>
                                    <p>{new Date(match.match_date).toLocaleTimeString('en-US', {hour: '2-digit', minute:'2-digit'})}, {new Date(match.match_date).toLocaleDateString('es-ES', { day: 'numeric', month: 'long', year: 'numeric' })}</p>
                                </div>
                                <div className="border-t border-gray-100 pt-4">
                                    <p>{match.home_team?.country}, {match.league?.country}</p>
                                </div>
                                <div className="border-t border-gray-100 pt-4 flex gap-2">
                                    <span className="font-bold text-gray-900">Asistencia:</span>
                                    <span className="text-gray-900">{match.attendance ? match.attendance.toLocaleString() : '-'}</span>
                                </div>
                                <div className="border-t border-gray-100 pt-4 flex gap-2">
                                    <span className="font-bold text-gray-900">Árbitros:</span>
                                    <span className="text-gray-900">{match.referee_name || '-'}</span>
                                </div>
                            </div>
                        </div>

                        {/* Analysis Insights */}
                        {match.prediction?.ai_insight && (
                            <div className="bg-indigo-900/10 border border-indigo-500/20 rounded-sm p-6">
                                <h3 className="text-[14px] font-bold text-indigo-400 mb-4 pb-3 border-b border-indigo-500/10">Análisis xG / xR y H2H</h3>
                                <div className="space-y-3 text-[13px] text-gray-700 font-medium">
                                    {match.prediction.ai_insight.split('\n').map((line, i) => (
                                        <p key={i} className={line.startsWith('-') ? "pl-4 relative before:content-[''] before:absolute before:left-0 before:top-2 before:w-1 before:h-1 before:bg-indigo-400 before:rounded-full" : "font-bold text-indigo-950 mb-2"}>
                                            {line.startsWith('-') ? line.substring(2) : line}
                                        </p>
                                    ))}
                                </div>
                            </div>
                        )}

                    </div>
                </div>
            </div>
        </DashboardLayout>
    );
}
