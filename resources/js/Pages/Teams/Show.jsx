import DashboardLayout from '../../Layouts/DashboardLayout';
import { Head, Link } from '@inertiajs/react';
import {
    LineChart, Line, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer,
    BarChart, Bar, Legend,
} from 'recharts';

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

export default function TeamsShow({ team, matchStats, homeStats, awayStats }) {
    const performanceData = (matchStats || []).reverse().map((stat, i) => ({
        match: `P${i + 1}`,
        xG: stat.xg,
        Goles: stat.goals_scored,
        'Goles Recibidos': stat.goals_conceded,
        Posesión: stat.possession,
    }));

    const homeVsAwayData = [
        {
            metric: 'xG Promedio',
            Local: parseFloat(homeStats?.avg_xg || 0),
            Visitante: parseFloat(awayStats?.avg_xg || 0),
        },
        {
            metric: 'Posesión %',
            Local: parseFloat(homeStats?.avg_possession || 0),
            Visitante: parseFloat(awayStats?.avg_possession || 0),
        },
        {
            metric: 'Partidos',
            Local: parseInt(homeStats?.total_matches || 0),
            Visitante: parseInt(awayStats?.total_matches || 0),
        },
    ];

    return (
        <DashboardLayout title={team?.name || 'Equipo'}>
            <Head title={team?.name || 'Equipo'} />

            {/* Team Header */}
            <div className="glass-card p-8 mb-6 animate-fade-in-up animate-pulse-glow">
                <div className="flex items-center gap-6">
                    <div className="w-20 h-20 rounded-2xl flex items-center justify-center text-3xl font-black"
                        style={{
                            background: 'linear-gradient(135deg, rgba(99, 102, 241, 0.3), rgba(6, 182, 212, 0.3))',
                            border: '2px solid rgba(99, 102, 241, 0.4)',
                        }}>
                        {team?.short_name || team?.name?.substring(0, 3)}
                    </div>
                    <div>
                        <h1 className="text-3xl font-black gradient-text">{team?.name}</h1>
                        <p style={{ color: '#94a3b8' }}>{team?.country} • {team?.venue_name}</p>
                    </div>
                </div>
            </div>

            {/* Quick Stats */}
            <div className="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                {[
                    { label: 'xG Local', value: homeStats?.avg_xg || '—', color: '#6366f1', icon: '🏠' },
                    { label: 'xG Visitante', value: awayStats?.avg_xg || '—', color: '#06b6d4', icon: '✈️' },
                    { label: 'Posesión Local', value: `${homeStats?.avg_possession || 0}%`, color: '#10b981', icon: '⚽' },
                    { label: 'Partidos Total', value: (parseInt(homeStats?.total_matches || 0) + parseInt(awayStats?.total_matches || 0)), color: '#f59e0b', icon: '📊' },
                ].map((stat, i) => (
                    <div key={i} className={`glass-card p-4 text-center animate-fade-in-up stagger-${i + 1}`}>
                        <span className="text-2xl">{stat.icon}</span>
                        <p className="text-2xl font-bold mt-2" style={{ color: stat.color }}>{stat.value}</p>
                        <p className="text-xs mt-1" style={{ color: '#94a3b8' }}>{stat.label}</p>
                    </div>
                ))}
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                {/* Performance over time */}
                <div className="glass-card p-6 animate-fade-in-up stagger-2">
                    <h3 className="text-lg font-bold mb-4 gradient-text">Rendimiento xG (Últimos Partidos)</h3>
                    <ResponsiveContainer width="100%" height={300}>
                        <LineChart data={performanceData}>
                            <CartesianGrid strokeDasharray="3 3" stroke="rgba(99,102,241,0.1)" />
                            <XAxis dataKey="match" tick={{ fill: '#94a3b8', fontSize: 11 }} />
                            <YAxis tick={{ fill: '#94a3b8', fontSize: 11 }} />
                            <Tooltip content={<CustomTooltip />} />
                            <Line type="monotone" dataKey="xG" stroke="#6366f1" strokeWidth={2}
                                dot={{ fill: '#6366f1', r: 4 }} activeDot={{ r: 6 }} />
                            <Line type="monotone" dataKey="Goles" stroke="#10b981" strokeWidth={2}
                                dot={{ fill: '#10b981', r: 4 }} />
                            <Line type="monotone" dataKey="Goles Recibidos" stroke="#ef4444" strokeWidth={2}
                                strokeDasharray="5 5" dot={{ fill: '#ef4444', r: 3 }} />
                            <Legend wrapperStyle={{ fontSize: '12px', color: '#94a3b8' }} />
                        </LineChart>
                    </ResponsiveContainer>
                </div>

                {/* Home vs Away */}
                <div className="glass-card p-6 animate-fade-in-up stagger-3">
                    <h3 className="text-lg font-bold mb-4 gradient-text">Local vs Visitante</h3>
                    <ResponsiveContainer width="100%" height={300}>
                        <BarChart data={homeVsAwayData}>
                            <CartesianGrid strokeDasharray="3 3" stroke="rgba(99,102,241,0.1)" />
                            <XAxis dataKey="metric" tick={{ fill: '#94a3b8', fontSize: 11 }} />
                            <YAxis tick={{ fill: '#94a3b8', fontSize: 11 }} />
                            <Tooltip content={<CustomTooltip />} />
                            <Bar dataKey="Local" fill="#6366f1" radius={[4, 4, 0, 0]} />
                            <Bar dataKey="Visitante" fill="#06b6d4" radius={[4, 4, 0, 0]} />
                            <Legend wrapperStyle={{ fontSize: '12px', color: '#94a3b8' }} />
                        </BarChart>
                    </ResponsiveContainer>
                </div>
            </div>

            {/* Recent Match Stats */}
            <div className="glass-card p-6 animate-fade-in-up">
                <h3 className="text-lg font-bold mb-4 gradient-text">Últimos Partidos Detallados</h3>
                <div className="overflow-x-auto">
                    <table className="data-table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Liga</th>
                                <th>Condición</th>
                                <th>xG</th>
                                <th>Goles</th>
                                <th>Recibidos</th>
                                <th>Posesión</th>
                                <th>Tiros</th>
                            </tr>
                        </thead>
                        <tbody>
                            {(matchStats || []).map((stat, i) => (
                                <tr key={i} className="hover:bg-indigo-900/40 cursor-pointer transition-colors" onClick={() => window.location.href = `/matches/${stat.match_id}`}>
                                    <td className="text-sm">
                                        {new Date(stat.match_date).toLocaleDateString('es-ES', {
                                            day: '2-digit', month: 'short'
                                        })}
                                    </td>
                                    <td><span className="badge badge-info">{stat.league_name}</span></td>
                                    <td>
                                        <span className={`badge ${stat.is_home ? 'badge-success' : 'badge-warning'}`}>
                                            {stat.is_home ? 'Local' : 'Visitante'}
                                        </span>
                                    </td>
                                    <td className="font-bold" style={{ color: '#818cf8' }}>{stat.xg}</td>
                                    <td className="font-bold" style={{ color: '#10b981' }}>{stat.goals_scored}</td>
                                    <td style={{ color: stat.goals_conceded > 1 ? '#ef4444' : '#94a3b8' }}>
                                        {stat.goals_conceded}
                                    </td>
                                    <td>{stat.possession}%</td>
                                    <td>{stat.shots_on_target}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </DashboardLayout>
    );
}
