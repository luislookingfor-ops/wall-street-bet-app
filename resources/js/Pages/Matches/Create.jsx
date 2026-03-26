import DashboardLayout from '../../Layouts/DashboardLayout';
import { Head, useForm } from '@inertiajs/react';
import { useState } from 'react';

export default function Create({ leagues, teams }) {
    const { data, setData, post, processing, errors } = useForm({
        league_name: '',
        home_team_name: '',
        away_team_name: '',
        match_date: '',
        status: 'finished',
        home_goals: 0,
        away_goals: 0,
        venue_name: '',
        scorers: [],
        stats: {
            home: { possession: 50, shots_total: 0, shots_on_target: 0, corners: 0, fouls: 0, yellow_cards: 0 },
            away: { possession: 50, shots_total: 0, shots_on_target: 0, corners: 0, fouls: 0, yellow_cards: 0 },
        }
    });

    const [newScorer, setNewScorer] = useState({ name: '', minute: '', team: 'home' });

    const addScorer = () => {
        if (!newScorer.name || !newScorer.minute) return;
        setData('scorers', [...data.scorers, newScorer]);
        setNewScorer({ name: '', minute: '', team: 'home' });
    };

    const removeScorer = (index) => {
        setData('scorers', data.scorers.filter((_, i) => i !== index));
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/matches');
    };

    const updateNestedStat = (team, field, value) => {
        setData('stats', {
            ...data.stats,
            [team]: {
                ...data.stats[team],
                [field]: value
            }
        });
    };

    const inputClass = "w-full bg-[#1e1b4b]/50 border border-indigo-500/30 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-indigo-500 transition-colors";
    const labelClass = "block text-xs font-bold text-gray-400 uppercase mb-1";

    return (
        <DashboardLayout title="Subir Estadísticas Manualmente">
            <Head title="Subir Partido" />

            <div className="max-w-4xl mx-auto py-6">
                {/* Error Summary */}
                {Object.keys(errors).length > 0 && (
                    <div className="bg-red-500/10 border border-red-500/50 p-4 rounded-lg mb-6 animate-shake">
                        <p className="text-red-500 font-bold mb-2">Por favor, corrige los siguientes errores:</p>
                        <ul className="list-disc list-inside text-red-400 text-sm">
                            {Object.entries(errors).map(([key, value]) => (
                                <li key={key}>{value}</li>
                            ))}
                        </ul>
                    </div>
                )}
                <form onSubmit={handleSubmit} className="space-y-8">
                    {/* Mode Toggle */}
                    <div className="flex p-1 bg-[#1e1b4b]/50 rounded-xl max-w-sm mb-6 border border-indigo-500/20">
                        <button 
                            type="button"
                            onClick={() => setData('status', 'finished')}
                            className={`flex-1 py-2 px-4 rounded-lg text-sm font-bold transition-all ${data.status === 'finished' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/20' : 'text-gray-400 hover:text-white'}`}
                        >
                            Resultado Real
                        </button>
                        <button 
                            type="button"
                            onClick={() => setData('status', 'scheduled')}
                            className={`flex-1 py-2 px-4 rounded-lg text-sm font-bold transition-all ${data.status === 'scheduled' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/20' : 'text-gray-400 hover:text-white'}`}
                        >
                            Próximo Partido
                        </button>
                    </div>

                    {/* General Info */}
                    <div className="glass-card p-6 space-y-4">
                        <h3 className="text-lg font-bold gradient-text mb-4">Información General</h3>
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label className={labelClass}>Liga (Escribe o selecciona)</label>
                                <input 
                                    list="leagues-list"
                                    className={`${inputClass} ${errors.league_name ? 'border-red-500' : ''}`}
                                    value={data.league_name} 
                                    onChange={e => setData('league_name', e.target.value)}
                                    placeholder="Nombre de la liga..."
                                />
                                <datalist id="leagues-list">
                                    {leagues.map(l => <option key={l.id} value={l.name} />)}
                                </datalist>
                                {errors.league_name && <p className="text-red-500 text-xs mt-1">{errors.league_name}</p>}
                            </div>
                            <div>
                                <label className={labelClass}>Fecha y Hora</label>
                                <input 
                                    type="datetime-local" 
                                    className={`${inputClass} ${errors.match_date ? 'border-red-500' : ''}`}
                                    value={data.match_date} 
                                    onChange={e => setData('match_date', e.target.value)} 
                                />
                                {errors.match_date && <p className="text-red-500 text-xs mt-1">{errors.match_date}</p>}
                            </div>
                            <div>
                                <label className={labelClass}>Equipo Local</label>
                                <input 
                                    list="teams-list"
                                    className={`${inputClass} ${errors.home_team_name ? 'border-red-500' : ''}`}
                                    value={data.home_team_name} 
                                    onChange={e => setData('home_team_name', e.target.value)}
                                    placeholder="Nombre del equipo..."
                                />
                                {errors.home_team_name && <p className="text-red-500 text-xs mt-1">{errors.home_team_name}</p>}
                            </div>
                            <div>
                                <label className={labelClass}>Equipo Visitante</label>
                                <input 
                                    list="teams-list"
                                    className={`${inputClass} ${errors.away_team_name ? 'border-red-500' : ''}`}
                                    value={data.away_team_name} 
                                    onChange={e => setData('away_team_name', e.target.value)}
                                    placeholder="Nombre del equipo..."
                                />
                                <datalist id="teams-list">
                                    {teams.map(t => <option key={t.id} value={t.name} />)}
                                </datalist>
                                {errors.away_team_name && <p className="text-red-500 text-xs mt-1">{errors.away_team_name}</p>}
                            </div>
                        </div>
                    </div>

                    {/* Result & Stats - Only show if Finished */}
                    {data.status === 'finished' && (
                        <>
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {/* Home Stats */}
                                <div className="glass-card p-6 space-y-4" style={{ borderLeft: '4px solid #6366f1' }}>
                                    <h3 className="font-bold text-indigo-400">Estadísticas Local</h3>
                                    <div className="grid grid-cols-2 gap-4">
                                        <div>
                                            <label className={labelClass}>Goles</label>
                                            <input type="number" className={inputClass} value={data.home_goals} onChange={e => setData('home_goals', e.target.value)} />
                                        </div>
                                        <div>
                                            <label className={labelClass}>Posesión %</label>
                                            <input type="number" step="0.1" className={inputClass} value={data.stats.home.possession} 
                                                onChange={e => updateNestedStat('home', 'possession', e.target.value)} />
                                        </div>
                                        <div>
                                            <label className={labelClass}>Tiros Totales</label>
                                            <input type="number" className={inputClass} value={data.stats.home.shots_total} 
                                                onChange={e => updateNestedStat('home', 'shots_total', e.target.value)} />
                                        </div>
                                        <div>
                                            <label className={labelClass}>A Puerta</label>
                                            <input type="number" className={inputClass} value={data.stats.home.shots_on_target} 
                                                onChange={e => updateNestedStat('home', 'shots_on_target', e.target.value)} />
                                        </div>
                                        <div>
                                            <label className={labelClass}>Corners</label>
                                            <input type="number" className={inputClass} value={data.stats.home.corners} 
                                                onChange={e => updateNestedStat('home', 'corners', e.target.value)} />
                                        </div>
                                        <div>
                                            <label className={labelClass}>Tarjetas</label>
                                            <input type="number" className={inputClass} value={data.stats.home.yellow_cards} 
                                                onChange={e => updateNestedStat('home', 'yellow_cards', e.target.value)} />
                                        </div>
                                    </div>
                                </div>

                                {/* Away Stats */}
                                <div className="glass-card p-6 space-y-4" style={{ borderLeft: '4px solid #ef4444' }}>
                                    <h3 className="font-bold text-red-400">Estadísticas Visitante</h3>
                                    <div className="grid grid-cols-2 gap-4">
                                        <div>
                                            <label className={labelClass}>Goles</label>
                                            <input type="number" className={inputClass} value={data.away_goals} onChange={e => setData('away_goals', e.target.value)} />
                                        </div>
                                        <div>
                                            <label className={labelClass}>Posesión %</label>
                                            <input type="number" step="0.1" className={inputClass} value={data.stats.away.possession} 
                                                onChange={e => updateNestedStat('away', 'possession', e.target.value)} />
                                        </div>
                                        <div>
                                            <label className={labelClass}>Tiros Totales</label>
                                            <input type="number" className={inputClass} value={data.stats.away.shots_total} 
                                                onChange={e => updateNestedStat('away', 'shots_total', e.target.value)} />
                                        </div>
                                        <div>
                                            <label className={labelClass}>A Puerta</label>
                                            <input type="number" className={inputClass} value={data.stats.away.shots_on_target} 
                                                onChange={e => updateNestedStat('away', 'shots_on_target', e.target.value)} />
                                        </div>
                                        <div>
                                            <label className={labelClass}>Corners</label>
                                            <input type="number" className={inputClass} value={data.stats.away.corners} 
                                                onChange={e => updateNestedStat('away', 'corners', e.target.value)} />
                                        </div>
                                        <div>
                                            <label className={labelClass}>Tarjetas</label>
                                            <input type="number" className={inputClass} value={data.stats.away.yellow_cards} 
                                                onChange={e => updateNestedStat('away', 'yellow_cards', e.target.value)} />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </>
                    )}

                    {/* Scorers */}
                    <div className="glass-card p-6">
                        <h3 className="text-lg font-bold gradient-text mb-4">Goleadores</h3>
                        <div className="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                            <input type="text" placeholder="Nombre" className={inputClass} value={newScorer.name} onChange={e => setNewScorer({...newScorer, name: e.target.value})} />
                            <input type="text" placeholder="Minuto (ej: 45+2)" className={inputClass} value={newScorer.minute} onChange={e => setNewScorer({...newScorer, minute: e.target.value})} />
                            <select className={inputClass} value={newScorer.team} onChange={e => setNewScorer({...newScorer, team: e.target.value})}>
                                <option value="home">Local</option>
                                <option value="away">Visitante</option>
                            </select>
                            <button type="button" onClick={addScorer} className="bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg transition-colors">
                                Añadir
                            </button>
                        </div>
                        <div className="space-y-2">
                            {data.scorers.map((s, i) => (
                                <div key={i} className="flex items-center justify-between bg-indigo-500/10 p-2 rounded border border-indigo-500/20">
                                    <span className="text-sm">
                                        {s.team === 'home' ? '🏠' : '🚌'} <strong>{s.name}</strong> - {s.minute}'
                                    </span>
                                    <button type="button" onClick={() => removeScorer(i)} className="text-red-400 hover:text-red-300">✕</button>
                                </div>
                            ))}
                        </div>
                    </div>

                    <div className="flex justify-end pt-4">
                        <button 
                            type="submit" 
                            disabled={processing}
                            className="px-8 py-3 bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-700 hover:to-cyan-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/20 transition-all disabled:opacity-50"
                        >
                            {processing ? 'Guardando...' : 'Registrar Partido'}
                        </button>
                    </div>
                </form>
            </div>
        </DashboardLayout>
    );
}
