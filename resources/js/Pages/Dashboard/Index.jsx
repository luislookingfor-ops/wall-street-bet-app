import DashboardLayout from '../../Layouts/DashboardLayout';
import { Head, Link } from '@inertiajs/react';
import {
    BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer,
    RadarChart, PolarGrid, PolarAngleAxis, PolarRadiusAxis, Radar,
    PieChart, Pie, Cell, Legend,
} from 'recharts';

const COLORS = ['#6366f1', '#06b6d4', '#10b981', '#f59e0b', '#ef4444', '#ec4899', '#8b5cf6', '#14b8a6'];

function StatCard({ label, value, icon, color, delay = 0 }) {
    return (
        <div className={`glass-card stat-glow p-5 animate-fade-in-up stagger-${delay}`}>
            <div className="flex items-center justify-between mb-3">
                <span className="text-2xl">{icon}</span>
                <span className="text-xs font-medium px-2 py-1 rounded-full"
                    style={{ background: `${color}20`, color: color, border: `1px solid ${color}40` }}>
                    Live
                </span>
            </div>
            <p className="text-3xl font-bold" style={{ color }}>{value}</p>
            <p className="text-sm mt-1" style={{ color: '#94a3b8' }}>{label}</p>
        </div>
    );
}

function MatchRow({ match }) {
    const prediction = match.prediction;
    const isCorrect = prediction?.was_correct;

    return (
        <tr 
            onClick={() => window.location.href = `/matches/${match.id}`}
            className="cursor-pointer hover:bg-white/5 transition-colors"
        >
            <td>
                <div className="flex items-center gap-2">
                    <span className="font-medium">{match.home_team?.name}</span>
                    <span className="text-xs" style={{ color: '#94a3b8' }}>vs</span>
                    <span className="font-medium">{match.away_team?.name}</span>
                </div>
            </td>
            <td>
                <span className="font-bold text-lg">
                    {match.home_goals} - {match.away_goals}
                </span>
            </td>
            <td>
                <span className="badge badge-info">{match.league?.name}</span>
            </td>
            <td>
                {prediction && (
                    <div className="flex gap-1 text-xs">
                        <span style={{ color: '#10b981' }}>{prediction.home_win_prob}%</span>
                        <span style={{ color: '#94a3b8' }}>/</span>
                        <span style={{ color: '#f59e0b' }}>{prediction.draw_prob}%</span>
                        <span style={{ color: '#94a3b8' }}>/</span>
                        <span style={{ color: '#ef4444' }}>{prediction.away_win_prob}%</span>
                    </div>
                )}
            </td>
            <td>
                {isCorrect !== null && isCorrect !== undefined && (
                    <span className={`badge ${isCorrect ? 'badge-success' : 'badge-danger'}`}>
                        {isCorrect ? '✓ Acertó' : '✗ Falló'}
                    </span>
                )}
            </td>
            <td onClick={(e) => e.stopPropagation()}>
                <button 
                    onClick={(e) => {
                        e.preventDefault();
                        if(confirm('¿Eliminar este partido y limpiar equipos/ligas aislados?')) {
                            import('@inertiajs/react').then(({ router }) => {
                                router.delete(`/matches/${match.id}`);
                            });
                        }
                    }}
                    className="p-1 hover:bg-red-500/20 text-red-500/60 hover:text-red-500 rounded transition-colors"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </td>
        </tr>
    );
}

const CustomTooltip = ({ active, payload, label }) => {
    if (!active || !payload) return null;
    return (
        <div className="glass-card p-3 text-sm" style={{ border: '1px solid rgba(99, 102, 241, 0.3)' }}>
            <p className="font-bold mb-1">{label}</p>
            {payload.map((entry, i) => (
                <p key={i} style={{ color: entry.color }}>
                    {entry.name}: <strong>{entry.value}</strong>
                </p>
            ))}
        </div>
    );
};

export default function DashboardIndex({
    topTeams, recentMatches, upcomingMatches,
    accuracy, totalPredictions, correctPredictions,
    leagues, xgData,
}) {
    const xgChartData = (xgData || []).map(t => ({
        name: t.short_name || t.name.substring(0, 6),
        xG: parseFloat(t.avg_xg),
        'Tiros a Puerta': parseFloat(t.avg_shots_on_target),
        Posesión: parseFloat(t.avg_possession),
        Corners: parseFloat(t.avg_corners),
    }));

    const radarData = (xgData || []).slice(0, 6).map(t => ({
        team: t.short_name || t.name.substring(0, 5),
        xG: parseFloat(t.avg_xg) * 20,
        shots: parseFloat(t.avg_shots_on_target) * 5,
        possession: parseFloat(t.avg_possession),
        corners: parseFloat(t.avg_corners) * 8,
    }));

    const accuracyPieData = [
        { name: 'Aciertos', value: correctPredictions || 0 },
        { name: 'Fallos', value: (totalPredictions || 0) - (correctPredictions || 0) },
    ];

    return (
        <DashboardLayout title="Panel Principal">
            <Head title="Dashboard" />

            {/* KPI Cards */}
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                <StatCard
                    label="Precisión del Modelo"
                    value={`${accuracy}%`}
                    icon="🎯"
                    color="#10b981"
                    delay={1}
                />
                <StatCard
                    label="Total Predicciones"
                    value={totalPredictions || 0}
                    icon="🤖"
                    color="#6366f1"
                    delay={2}
                />
                <StatCard
                    label="Predicciones Correctas"
                    value={correctPredictions || 0}
                    icon="✅"
                    color="#06b6d4"
                    delay={3}
                />
                <StatCard
                    label="Ligas Monitoreadas"
                    value={leagues?.length || 0}
                    icon="🏆"
                    color="#f59e0b"
                    delay={4}
                />
            </div>

            {/* Charts Row */}
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                {/* xG BarChart */}
                <div className="glass-card p-6 lg:col-span-2 animate-fade-in-up stagger-2">
                    <h3 className="text-lg font-bold mb-4 gradient-text">Eficiencia xG por Equipo</h3>
                    <ResponsiveContainer width="100%" height={320}>
                        <BarChart data={xgChartData}>
                            <CartesianGrid strokeDasharray="3 3" stroke="rgba(99,102,241,0.1)" />
                            <XAxis dataKey="name" tick={{ fill: '#94a3b8', fontSize: 11 }} />
                            <YAxis tick={{ fill: '#94a3b8', fontSize: 11 }} />
                            <Tooltip content={<CustomTooltip />} />
                            <Bar dataKey="xG" fill="#6366f1" radius={[4, 4, 0, 0]} />
                            <Bar dataKey="Tiros a Puerta" fill="#06b6d4" radius={[4, 4, 0, 0]} />
                        </BarChart>
                    </ResponsiveContainer>
                </div>

                {/* Accuracy PieChart */}
                <div className="glass-card p-6 animate-fade-in-up stagger-3">
                    <h3 className="text-lg font-bold mb-4 gradient-text">Precisión del Algoritmo</h3>
                    <ResponsiveContainer width="100%" height={320}>
                        <PieChart>
                            <Pie
                                data={accuracyPieData}
                                cx="50%"
                                cy="50%"
                                innerRadius={70}
                                outerRadius={100}
                                paddingAngle={5}
                                dataKey="value"
                                label={({ name, value }) => `${name}: ${value}`}
                            >
                                <Cell fill="#10b981" />
                                <Cell fill="#ef4444" />
                            </Pie>
                            <Tooltip />
                            <Legend
                                wrapperStyle={{ fontSize: '12px', color: '#94a3b8' }}
                            />
                        </PieChart>
                    </ResponsiveContainer>
                </div>
            </div>

            {/* Radar + Upcoming */}
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                {/* Radar Chart */}
                <div className="glass-card p-6 animate-fade-in-up stagger-3">
                    <h3 className="text-lg font-bold mb-4 gradient-text">Radar de Rendimiento (Top 6)</h3>
                    <ResponsiveContainer width="100%" height={300}>
                        <RadarChart data={[
                            { metric: 'xG', ...Object.fromEntries(radarData.map(t => [t.team, t.xG])) },
                            { metric: 'Tiros', ...Object.fromEntries(radarData.map(t => [t.team, t.shots])) },
                            { metric: 'Posesión', ...Object.fromEntries(radarData.map(t => [t.team, t.possession])) },
                            { metric: 'Corners', ...Object.fromEntries(radarData.map(t => [t.team, t.corners])) },
                        ]}>
                            <PolarGrid stroke="rgba(99,102,241,0.2)" />
                            <PolarAngleAxis dataKey="metric" tick={{ fill: '#94a3b8', fontSize: 11 }} />
                            <PolarRadiusAxis tick={{ fill: '#94a3b8', fontSize: 9 }} />
                            {radarData.slice(0, 3).map((t, i) => (
                                <Radar key={t.team} name={t.team} dataKey={t.team}
                                    stroke={COLORS[i]} fill={COLORS[i]} fillOpacity={0.15} />
                            ))}
                            <Legend wrapperStyle={{ fontSize: '12px', color: '#94a3b8' }} />
                            <Tooltip content={<CustomTooltip />} />
                        </RadarChart>
                    </ResponsiveContainer>
                </div>

                {/* Upcoming Matches */}
                <div className="glass-card p-6 animate-fade-in-up stagger-4">
                    <h3 className="text-lg font-bold mb-4 gradient-text">Próximos Partidos</h3>
                    <div className="space-y-3">
                        {(upcomingMatches || []).map((match) => (
                            <Link key={match.id} href={`/matches/${match.id}`} className="p-4 rounded-xl flex items-center justify-between hover:scale-[1.01] transition-transform cursor-pointer"
                                style={{ background: 'rgba(99, 102, 241, 0.05)', border: '1px solid rgba(99, 102, 241, 0.1)' }}>
                                <div>
                                    <p className="font-medium text-sm">
                                        {match.home_team?.name} vs {match.away_team?.name}
                                    </p>
                                    <p className="text-xs mt-1" style={{ color: '#94a3b8' }}>
                                        {match.league?.name} • {new Date(match.match_date).toLocaleDateString('es-ES', {
                                            day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit'
                                        })}
                                    </p>
                                </div>
                                {match.prediction && (
                                    <div className="flex items-center gap-3">
                                        <div className="flex gap-1 text-xs">
                                            <span className="px-2 py-0.5 rounded" style={{ background: 'rgba(16, 185, 129, 0.15)', color: '#10b981' }}>
                                                {match.prediction.home_win_prob}%
                                            </span>
                                            <span className="px-2 py-0.5 rounded" style={{ background: 'rgba(245, 158, 11, 0.15)', color: '#f59e0b' }}>
                                                {match.prediction.draw_prob}%
                                            </span>
                                            <span className="px-2 py-0.5 rounded" style={{ background: 'rgba(239, 68, 68, 0.15)', color: '#ef4444' }}>
                                                {match.prediction.away_win_prob}%
                                            </span>
                                        </div>
                                        
                                        <button 
                                            onClick={(e) => {
                                                e.preventDefault();
                                                e.stopPropagation();
                                                if(confirm('¿Eliminar este partido programado y limpiar datos aislados?')) {
                                                    import('@inertiajs/react').then(({ router }) => {
                                                        router.delete(`/matches/${match.id}`);
                                                    });
                                                }
                                            }}
                                            className="p-1.5 hover:bg-red-500/20 text-red-500/40 hover:text-red-500 rounded-lg transition-colors ml-2"
                                            title="Eliminar Partido Programado"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                )}
                            </Link>
                        ))}
                        {(!upcomingMatches || upcomingMatches.length === 0) && (
                            <p className="text-sm" style={{ color: '#94a3b8' }}>No hay partidos próximos programados.</p>
                        )}
                    </div>
                </div>
            </div>

            {/* Recent Matches Table */}
            <div className="glass-card p-6 animate-fade-in-up">
                <div className="flex items-center justify-between mb-4">
                    <h3 className="text-lg font-bold gradient-text">Últimos Resultados</h3>
                    <div className="flex items-center gap-4">
                        <Link href="/matches/create" className="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-lg transition-colors flex items-center gap-2">
                            <span>+</span>
                            <span>Subir Partido</span>
                        </Link>
                        <Link href="/matches" className="text-sm font-medium"
                            style={{ color: '#818cf8' }}>
                            Ver todos →
                        </Link>
                    </div>
                </div>
                <div className="overflow-x-auto">
                    <table className="data-table">
                        <thead>
                            <tr>
                                <th>Partido</th>
                                <th>Resultado</th>
                                <th>Liga</th>
                                <th>Predicción (L/E/V)</th>
                                <th>Acierto</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            {(recentMatches || []).map((match) => (
                                <MatchRow key={match.id} match={match} />
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </DashboardLayout>
    );
}
