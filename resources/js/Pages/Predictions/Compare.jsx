import DashboardLayout from '../../Layouts/DashboardLayout';
import { Head, router, useForm } from '@inertiajs/react';
import { useState } from 'react';
import {
    BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer,
    RadarChart, PolarGrid, PolarAngleAxis, PolarRadiusAxis, Radar
} from 'recharts';

const CustomTooltip = ({ active, payload, label }) => {
    if (!active || !payload) return null;
    return (
        <div className="glass-card p-3 text-sm" style={{ border: '1px solid rgba(99, 102, 241, 0.3)' }}>
            <p className="font-bold mb-1">{label}</p>
            {payload.map((entry, i) => (
                <p key={i} style={{ color: entry.color }}>
                    {entry.name}: <strong>{entry.value}%</strong>
                </p>
            ))}
        </div>
    );
};

export default function PredictionsCompare({ predictions, accuracyByLeague, globalMetrics, leagues, filters }) {
    const data = predictions?.data || [];
    const [selectedMatch, setSelectedMatch] = useState(null);

    const { data: formData, setData, post, processing, reset } = useForm({
        league_name: '',
        home_team_name: '',
        away_team_name: '',
        match_date: '',
        status: 'finished',
        home_goals: 0,
        away_goals: 0,
        stats: {
            home: {
                possession: 50,
                shots_total: 0,
                shots_on_target: 0,
                corners: 0,
                yellow_cards: 0,
            },
            away: {
                possession: 50,
                shots_total: 0,
                shots_on_target: 0,
                corners: 0,
                yellow_cards: 0,
            }
        }
    });

    const handleFilter = (key, value) => {
        router.get('/predictions/compare', { ...filters, [key]: value || undefined }, {
            preserveState: true, preserveScroll: true,
        });
    };

    const openResultModal = (match) => {
        setSelectedMatch(match);
        setData({
            ...formData,
            league_name: match.league.name,
            home_team_name: match.home_team.name,
            away_team_name: match.away_team.name,
            match_date: match.match_date,
            status: 'finished',
        });
    };

    const submitResult = (e) => {
        e.preventDefault();
        post('/matches', {
            onSuccess: () => {
                setSelectedMatch(null);
                reset();
            },
        });
    };

    const accuracyChartData = (accuracyByLeague || []).map(l => ({
        name: l.name,
        Acierto: parseFloat(l.accuracy),
    }));

    const globalMetricData = [
        { subject: 'Resultado', A: globalMetrics?.res || 0, fullMark: 100 },
        { subject: 'Goles', A: globalMetrics?.goals || 0, fullMark: 100 },
        { subject: 'Posesión', A: globalMetrics?.possession || 0, fullMark: 100 },
        { subject: 'Tiros', A: globalMetrics?.shots || 0, fullMark: 100 },
        { subject: 'Corners', A: globalMetrics?.corners || 0, fullMark: 100 },
        { subject: 'Tarjetas', A: globalMetrics?.cards || 0, fullMark: 100 },
    ];

    return (
        <DashboardLayout title="Comparativa: Predicción vs Realidad">
            <Head title="Comparativa" />

            {/* Overall Metric Averages */}
            <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8 text-white">
                {[
                    { label: 'Resultado', val: globalMetrics?.res, color: '#6366f1' },
                    { label: 'Goles', val: globalMetrics?.goals, color: '#10b981' },
                    { label: 'Posesión', val: globalMetrics?.possession, color: '#f59e0b' },
                    { label: 'Tiros', val: globalMetrics?.shots, color: '#06b6d4' },
                    { label: 'Corners', val: globalMetrics?.corners, color: '#ec4899' },
                    { label: 'Tarjetas', val: globalMetrics?.cards, color: '#ef4444' },
                ].map((m, i) => (
                    <div key={i} className="glass-card p-4 text-center animate-fade-in-up" style={{ animationDelay: `${i * 0.1}s` }}>
                        <p className="text-2xl font-black" style={{ color: m.color }}>{m.val || 0}%</p>
                        <p className="text-[10px] font-bold uppercase mt-1 text-gray-400">{m.label}</p>
                    </div>
                ))}
            </div>

            {/* Charts */}
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8 text-white">
                <div className="glass-card p-6 animate-fade-in-up">
                    <h3 className="text-lg font-bold mb-4 gradient-text">Precisión por Dimensión</h3>
                    <ResponsiveContainer width="100%" height={320}>
                        <RadarChart cx="50%" cy="50%" outerRadius="80%" data={globalMetricData}>
                            <PolarGrid stroke="rgba(99,102,241,0.2)" />
                            <PolarAngleAxis dataKey="subject" tick={{ fill: '#94a3b8', fontSize: 12 }} />
                            <PolarRadiusAxis angle={30} domain={[0, 100]} tick={{ fill: '#475569', fontSize: 10 }} />
                            <Radar name="Precisión %" dataKey="A" stroke="#6366f1" fill="#6366f1" fillOpacity={0.5} />
                            <Tooltip content={<CustomTooltip />} />
                        </RadarChart>
                    </ResponsiveContainer>
                </div>

                <div className="glass-card p-6 animate-fade-in-up stagger-2">
                    <h3 className="text-lg font-bold mb-4 gradient-text">Rendimiento por Liga</h3>
                    <ResponsiveContainer width="100%" height={320}>
                        <BarChart data={accuracyChartData} layout="vertical">
                            <CartesianGrid strokeDasharray="3 3" stroke="rgba(99,102,241,0.1)" horizontal={false} />
                            <XAxis type="number" domain={[0, 100]} tick={{ fill: '#94a3b8', fontSize: 10 }} />
                            <YAxis dataKey="name" type="category" tick={{ fill: '#94a3b8', fontSize: 11 }} width={100} />
                            <Tooltip content={<CustomTooltip />} />
                            <Bar dataKey="Acierto" fill="#10b981" radius={[0, 4, 4, 0]} barSize={20} />
                        </BarChart>
                    </ResponsiveContainer>
                </div>
            </div>

            {/* Detailed Table */}
            <div className="glass-card p-6 animate-fade-in-up shadow-2xl overflow-hidden border border-indigo-500/10">
                <div className="flex justify-between items-center mb-6 px-2">
                    <h3 className="text-xl font-bold gradient-text flex items-center gap-2">
                        <svg className="w-5 h-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                        Seguimiento: Motor v4 IA Adaptativa
                        <span className="ml-2 px-2 py-0.5 rounded-full bg-indigo-500/20 border border-indigo-500/30 text-[10px] text-indigo-300 uppercase tracking-widest animate-pulse">Weighted Learning</span>
                    </h3>
                    <div className="flex gap-4 items-center">
                        <label className="flex items-center gap-2 cursor-pointer group">
                             <div className="relative inline-flex items-center h-5 w-10 rounded-full bg-slate-700 transition-colors group-hover:bg-slate-600">
                                <input 
                                    type="checkbox" 
                                    className="sr-only peer"
                                    checked={filters?.only_selected !== '0' && filters?.only_selected !== false}
                                    onChange={(e) => handleFilter('only_selected', e.target.checked ? '1' : '0')}
                                />
                                <span className={`absolute left-1 h-3 w-3 rounded-full bg-white transition-transform ${filters?.only_selected !== '0' ? 'translate-x-5' : ''}`}></span>
                            </div>
                            <span className="text-xs font-bold text-gray-400 group-hover:text-white transition-colors">Solo Seleccionados</span>
                        </label>
                        <select
                            className="rounded-lg px-3 py-2 text-sm bg-[#1e1b4b]/50 border border-indigo-500/20 text-white focus:outline-none focus:border-indigo-500"
                            value={filters?.league_id || ''}
                            onChange={(e) => handleFilter('league_id', e.target.value)}
                        >
                            <option value="">Todas las ligas</option>
                            {(leagues || []).map(l => (
                                <option key={l.id} value={l.id}>{l.name}</option>
                            ))}
                        </select>
                    </div>
                </div>

                <div className="overflow-x-auto text-white">
                    <table className="w-full text-left border-collapse">
                        <thead>
                            <tr className="border-b border-indigo-500/20">
                                <th className="p-4 text-xs font-bold text-gray-400 uppercase">Partido</th>
                                <th className="p-4 text-xs font-bold text-gray-400 uppercase text-center">Goles (P vs R)</th>
                                <th className="p-4 text-xs font-bold text-gray-400 uppercase text-center">Tiros (P vs R)</th>
                                <th className="p-4 text-xs font-bold text-gray-400 uppercase text-center">Posesión (P vs R)</th>
                                <th className="p-4 text-xs font-bold text-gray-400 uppercase text-center">Corners (P vs R)</th>
                                <th className="p-4 text-xs font-bold text-gray-400 uppercase text-center">Tarjetas (P vs R)</th>
                                <th className="p-4 text-xs font-bold text-gray-400 uppercase text-center">Acierto Global</th>
                            </tr>
                        </thead>
                                <tbody className="divide-y divide-indigo-500/10">
                            {data.map((pred) => {
                                const match = pred.match;
                                const isScheduled = match?.status === 'scheduled';
                                const homeStats = match?.statistics?.find(s => s.team_id === match.home_team_id);
                                const awayStats = match?.statistics?.find(s => s.team_id === match.away_team_id);
                                
                                const toggleSelection = () => {
                                    router.post(`/predictions/${pred.id}/toggle-selection`, {}, {
                                        preserveScroll: true,
                                        preserveState: true
                                    });
                                };

                                return (
                                    <tr key={pred.id} className={`hover:bg-indigo-500/5 transition-colors group ${!pred.is_selected ? 'opacity-50' : ''}`}>
                                        <td className="p-4">
                                            <div className="flex items-center gap-3">
                                                <button 
                                                    onClick={toggleSelection}
                                                    className={`p-1.5 rounded transition-all ${pred.is_selected ? 'text-indigo-400' : 'text-slate-600 hover:text-slate-400'}`}
                                                    title={pred.is_selected ? "Quitar de seguimiento" : "Añadir a seguimiento"}
                                                >
                                                    <svg className="w-4 h-4" fill={pred.is_selected ? "currentColor" : "none"} viewBox="0 0 24 24" stroke="currentColor">
                                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                                    </svg>
                                                </button>
                                                <div className="flex flex-col">
                                                    <span className="text-white font-bold group-hover:text-indigo-300 transition-colors">
                                                        {match?.home_team?.name} vs {match?.away_team?.name}
                                                    </span>
                                                    <span className="text-[10px] text-gray-500 mt-1 uppercase tracking-wider">
                                                        {match?.league?.name} • {new Date(match?.match_date).toLocaleDateString()}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td className="p-4 text-center">
                                            {isScheduled ? (
                                                <button 
                                                    onClick={() => openResultModal(match)}
                                                    className="px-4 py-1 rounded bg-indigo-600 hover:bg-indigo-500 text-xs font-bold transition-all transform hover:scale-105"
                                                >
                                                    Subir Resultado Real
                                                </button>
                                            ) : (
                                                <div className="flex flex-col items-center">
                                                    <span className="text-sm font-bold text-white">
                                                        {pred.predicted_home_goals} - {pred.predicted_away_goals}
                                                        <span className="mx-2 text-gray-600">vs</span>
                                                        {match?.home_goals} - {match?.away_goals}
                                                    </span>
                                                    <div className="w-16 h-1 mt-1 bg-gray-800 rounded-full overflow-hidden">
                                                        <div className="h-full bg-green-500" style={{ width: `${pred.accuracy_goals}%` }}></div>
                                                    </div>
                                                </div>
                                            )}
                                        </td>
                                        <td className="p-4 text-center">
                                            {!isScheduled && (
                                                <div className="flex flex-col items-center">
                                                    <span className="text-sm font-bold text-white">
                                                        {Math.round((parseFloat(pred.predicted_shots_total_home) || 0) + (parseFloat(pred.predicted_shots_total_away) || 0))}
                                                        <span className="mx-2 text-gray-600">vs</span>
                                                        {(homeStats?.shots_total || 0) + (awayStats?.shots_total || 0)}
                                                    </span>
                                                    <div className="w-16 h-1 mt-1 bg-gray-800 rounded-full overflow-hidden">
                                                        <div className="h-full bg-cyan-500" style={{ width: `${pred.accuracy_shots || 0}%` }}></div>
                                                    </div>
                                                </div>
                                            )}
                                        </td>
                                        <td className="p-4 text-center">
                                            {!isScheduled && (
                                                <div className="flex flex-col items-center">
                                                    <span className="text-sm font-bold text-white">
                                                        {pred.predicted_possession_home}%
                                                        <span className="mx-2 text-gray-600">vs</span>
                                                        {homeStats?.possession || 0}%
                                                    </span>
                                                    <div className="w-16 h-1 mt-1 bg-gray-800 rounded-full overflow-hidden">
                                                        <div className="h-full bg-amber-500" style={{ width: `${pred.accuracy_possession || 0}%` }}></div>
                                                    </div>
                                                </div>
                                            )}
                                        </td>
                                        <td className="p-4 text-center">
                                            {!isScheduled && (
                                                <div className="flex flex-col items-center">
                                                    <span className="text-sm font-bold text-white">
                                                        {(parseFloat(pred.predicted_corners_home) || 0) + (parseFloat(pred.predicted_corners_away) || 0)}
                                                        <span className="mx-2 text-gray-600">vs</span>
                                                        {(homeStats?.corners || 0) + (awayStats?.corners || 0)}
                                                    </span>
                                                    <div className="w-16 h-1 mt-1 bg-gray-800 rounded-full overflow-hidden">
                                                        <div className="h-full bg-pink-500" style={{ width: `${pred.accuracy_corners || 0}%` }}></div>
                                                    </div>
                                                </div>
                                            )}
                                        </td>
                                        <td className="p-4 text-center">
                                            {!isScheduled && (
                                                <div className="flex flex-col items-center">
                                                    <span className="text-sm font-bold text-white">
                                                        {(parseFloat(pred.predicted_yellow_cards_home) || 0) + (parseFloat(pred.predicted_yellow_cards_away) || 0)}
                                                        <span className="mx-2 text-gray-600">vs</span>
                                                        {(homeStats?.yellow_cards || 0) + (awayStats?.yellow_cards || 0)}
                                                    </span>
                                                    <div className="w-16 h-1 mt-1 bg-gray-800 rounded-full overflow-hidden">
                                                        <div className="h-full bg-red-500" style={{ width: `${pred.accuracy_cards || 0}%` }}></div>
                                                    </div>
                                                </div>
                                            )}
                                        </td>
                                        <td className="p-4 text-center">
                                            {!isScheduled ? (
                                                <div className="flex flex-col items-center">
                                                    <span className={`text-sm font-black ${pred.was_correct ? 'text-green-400' : 'text-red-400'}`}>
                                                        {Math.round(parseFloat(pred.accuracy_res) || 0)}%
                                                    </span>
                                                    <span className="text-[10px] uppercase font-bold text-gray-600 mt-1">
                                                        {pred.was_correct ? 'Acertó Resultado' : 'Falló Resultado'}
                                                    </span>
                                                </div>
                                            ) : (
                                                <span className="text-[10px] text-indigo-400 uppercase font-bold animate-pulse">Pendiente</span>
                                            )}
                                        </td>
                                    </tr>
                                );
                            })}
                        </tbody>
                    </table>
                </div>
            </div>

            {/* Modal for Result Entry */}
            {selectedMatch && (
                <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm animate-fade-in text-white">
                    <div className="glass-card w-full max-w-2xl p-8 border border-indigo-500/30">
                        <div className="flex justify-between items-center mb-6">
                            <h2 className="text-2xl font-black gradient-text">Subir Resultado Real</h2>
                            <button onClick={() => setSelectedMatch(null)} className="text-gray-400 hover:text-white">✕</button>
                        </div>

                        <form onSubmit={submitResult} className="space-y-6">
                            <div className="flex items-center justify-between text-center">
                                <div className="flex-1">
                                    <p className="text-lg font-bold mb-2">{selectedMatch.home_team.name}</p>
                                    <input 
                                        type="number" 
                                        value={formData.home_goals} 
                                        onChange={e => setData('home_goals', e.target.value)}
                                        className="w-20 text-center text-3xl font-black bg-[#1e1b4b]/50 border border-indigo-500/20 rounded-xl p-2 focus:border-indigo-500 focus:outline-none"
                                    />
                                </div>
                                <div className="px-8 text-4xl font-black text-gray-700">VS</div>
                                <div className="flex-1">
                                    <p className="text-lg font-bold mb-2">{selectedMatch.away_team.name}</p>
                                    <input 
                                        type="number" 
                                        value={formData.away_goals} 
                                        onChange={e => setData('away_goals', e.target.value)}
                                        className="w-20 text-center text-3xl font-black bg-[#1e1b4b]/50 border border-indigo-500/20 rounded-xl p-2 focus:border-indigo-500 focus:outline-none"
                                    />
                                </div>
                            </div>

                            <div className="grid grid-cols-2 gap-8 py-4 border-y border-indigo-500/10">
                                <div className="space-y-4">
                                    <div>
                                        <label className="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Posesión Local (%)</label>
                                        <input 
                                            type="number" 
                                            value={formData.stats.home.possession} 
                                            onChange={e => setData('stats', { 
                                                ...formData.stats, 
                                                home: { ...formData.stats.home, possession: e.target.value },
                                                away: { ...formData.stats.away, possession: 100 - e.target.value }
                                            })} 
                                            className="w-full bg-[#1e1b4b]/50 border border-indigo-500/20 rounded p-2 focus:outline-none focus:border-indigo-500" 
                                        />
                                    </div>
                                    <div>
                                        <label className="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Tiros (L / V)</label>
                                        <div className="flex gap-2">
                                            <input 
                                                type="number" placeholder="L" 
                                                value={formData.stats.home.shots_total} 
                                                onChange={e => setData('stats', { ...formData.stats, home: { ...formData.stats.home, shots_total: e.target.value } })}
                                                className="w-1/2 bg-[#1e1b4b]/50 border border-indigo-500/20 rounded p-2" 
                                            />
                                            <input 
                                                type="number" placeholder="V" 
                                                value={formData.stats.away.shots_total} 
                                                onChange={e => setData('stats', { ...formData.stats, away: { ...formData.stats.away, shots_total: e.target.value } })}
                                                className="w-1/2 bg-[#1e1b4b]/50 border border-indigo-500/20 rounded p-2" 
                                            />
                                        </div>
                                    </div>
                                </div>
                                <div className="space-y-4">
                                    <div>
                                        <label className="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Tarjetas Amarillas (L / V)</label>
                                        <div className="flex gap-2">
                                            <input 
                                                type="number" placeholder="L" 
                                                value={formData.stats.home.yellow_cards} 
                                                onChange={e => setData('stats', { ...formData.stats, home: { ...formData.stats.home, yellow_cards: e.target.value } })}
                                                className="w-1/2 bg-[#1e1b4b]/50 border border-indigo-500/20 rounded p-2" 
                                            />
                                            <input 
                                                type="number" placeholder="V" 
                                                value={formData.stats.away.yellow_cards} 
                                                onChange={e => setData('stats', { ...formData.stats, away: { ...formData.stats.away, yellow_cards: e.target.value } })}
                                                className="w-1/2 bg-[#1e1b4b]/50 border border-indigo-500/20 rounded p-2" 
                                            />
                                        </div>
                                    </div>
                                    <div>
                                        <label className="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Corners (L / V)</label>
                                        <div className="flex gap-2">
                                            <input 
                                                type="number" placeholder="L" 
                                                value={formData.stats.home.corners} 
                                                onChange={e => setData('stats', { ...formData.stats, home: { ...formData.stats.home, corners: e.target.value } })}
                                                className="w-1/2 bg-[#1e1b4b]/50 border border-indigo-500/20 rounded p-2" 
                                            />
                                            <input 
                                                type="number" placeholder="V" 
                                                value={formData.stats.away.corners} 
                                                onChange={e => setData('stats', { ...formData.stats, away: { ...formData.stats.away, corners: e.target.value } })}
                                                className="w-1/2 bg-[#1e1b4b]/50 border border-indigo-500/20 rounded p-2" 
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button
                                type="submit"
                                disabled={processing}
                                className="w-full py-4 rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 font-bold text-lg transition-all shadow-lg border border-white/10"
                            >
                                {processing ? 'Guardando...' : 'Guardar Resultado y Finalizar Match'}
                            </button>
                        </form>
                    </div>
                </div>
            )}
        </DashboardLayout>
    );
}
