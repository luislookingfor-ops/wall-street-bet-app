import DashboardLayout from '../../Layouts/DashboardLayout';
import { Head, Link, router } from '@inertiajs/react';

export default function MatchesIndex({ matches, leagues, filters }) {
    const data = matches?.data || [];

    const handleFilter = (key, value) => {
        router.get('/matches', { ...filters, [key]: value || undefined }, {
            preserveState: true, preserveScroll: true,
        });
    };

    return (
        <DashboardLayout title="Partidos">
            <Head title="Partidos" />

            {/* Filters */}
            <div className="glass-card p-4 mb-6 flex flex-wrap gap-4 items-center animate-fade-in-up">
                <div>
                    <label className="text-xs font-medium block mb-1" style={{ color: '#94a3b8' }}>Liga</label>
                    <select
                        className="rounded-lg px-3 py-2 text-sm"
                        style={{
                            background: 'rgba(15, 10, 46, 0.8)',
                            border: '1px solid rgba(99, 102, 241, 0.2)',
                            color: '#e2e8f0',
                        }}
                        value={filters?.league_id || ''}
                        onChange={(e) => handleFilter('league_id', e.target.value)}
                    >
                        <option value="">Todas las ligas</option>
                        {(leagues || []).map(l => (
                            <option key={l.id} value={l.id}>{l.name}</option>
                        ))}
                    </select>
                </div>

                <div>
                    <label className="text-xs font-medium block mb-1" style={{ color: '#94a3b8' }}>Estado</label>
                    <select
                        className="rounded-lg px-3 py-2 text-sm"
                        style={{
                            background: 'rgba(15, 10, 46, 0.8)',
                            border: '1px solid rgba(99, 102, 241, 0.2)',
                            color: '#e2e8f0',
                        }}
                        value={filters?.status || ''}
                        onChange={(e) => handleFilter('status', e.target.value)}
                    >
                        <option value="">Todos</option>
                        <option value="finished">Finalizados</option>
                        <option value="scheduled">Programados</option>
                        <option value="live">En vivo</option>
                    </select>
                </div>

                <div>
                    <label className="text-xs font-medium block mb-1" style={{ color: '#94a3b8' }}>Condición</label>
                    <select
                        className="rounded-lg px-3 py-2 text-sm"
                        style={{
                            background: 'rgba(15, 10, 46, 0.8)',
                            border: '1px solid rgba(99, 102, 241, 0.2)',
                            color: '#e2e8f0',
                        }}
                        value={filters?.condition || ''}
                        onChange={(e) => handleFilter('condition', e.target.value)}
                    >
                        <option value="">Todos</option>
                        <option value="home">Local</option>
                        <option value="away">Visitante</option>
                    </select>
                </div>
            </div>

            {/* Matches List */}
            <div className="space-y-3">
                {data.map((match, idx) => (
                    <div key={match.id}
                        className="glass-card p-5 flex items-center justify-between animate-fade-in-up"
                        style={{ animationDelay: `${idx * 0.05}s` }}>
                        <div className="flex items-center gap-6 flex-1">
                            {/* Teams */}
                            <div className="flex items-center gap-3 min-w-[250px]">
                                <div className="text-right flex-1">
                                    <p className="font-semibold text-sm">{match.home_team?.name}</p>
                                    <p className="text-xs" style={{ color: '#94a3b8' }}>Local</p>
                                </div>
                                <div className="px-3 py-1 rounded-lg text-center min-w-[60px]"
                                    style={{ background: 'rgba(99, 102, 241, 0.15)' }}>
                                    {match.status === 'finished' ? (
                                        <span className="font-bold text-lg">
                                            {match.home_goals} - {match.away_goals}
                                        </span>
                                    ) : (
                                        <span className="text-xs" style={{ color: '#06b6d4' }}>
                                            {new Date(match.match_date).toLocaleDateString('es-ES', {
                                                day: '2-digit', month: 'short',
                                            })}
                                        </span>
                                    )}
                                </div>
                                <div className="flex-1">
                                    <p className="font-semibold text-sm">{match.away_team?.name}</p>
                                    <p className="text-xs" style={{ color: '#94a3b8' }}>Visitante</p>
                                </div>
                            </div>

                            {/* League Badge */}
                            <span className="badge badge-info">{match.league?.name}</span>

                            {/* xG Stats */}
                            {match.statistics && match.statistics.length >= 2 && (
                                <div className="text-xs" style={{ color: '#94a3b8' }}>
                                    xG: <span style={{ color: '#818cf8' }}>
                                        {match.statistics[0]?.xg} - {match.statistics[1]?.xg}
                                    </span>
                                </div>
                            )}
                        </div>

                        {/* Prediction & Actions */}
                        <div className="flex items-center gap-4">
                            {match.prediction && (
                                <div className="flex items-center gap-3">
                                    <div className="flex gap-1 text-xs">
                                        <span className="px-2 py-1 rounded"
                                            style={{ background: 'rgba(16, 185, 129, 0.15)', color: '#10b981' }}>
                                            L:{match.prediction.home_win_prob}%
                                        </span>
                                        <span className="px-2 py-1 rounded"
                                            style={{ background: 'rgba(245, 158, 11, 0.15)', color: '#f59e0b' }}>
                                            E:{match.prediction.draw_prob}%
                                        </span>
                                        <span className="px-2 py-1 rounded"
                                            style={{ background: 'rgba(239, 68, 68, 0.15)', color: '#ef4444' }}>
                                            V:{match.prediction.away_win_prob}%
                                        </span>
                                    </div>
                                    {match.prediction.was_correct !== null && match.prediction.was_correct !== undefined && (
                                        <span className={`badge ${match.prediction.was_correct ? 'badge-success' : 'badge-danger'}`}>
                                            {match.prediction.was_correct ? '✓' : '✗'}
                                        </span>
                                    )}
                                </div>
                            )}
                            
                            <button 
                                onClick={(e) => {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    if(confirm('¿Estás seguro de eliminar este partido? También se eliminarán los equipos y la liga si no tienen más partidos.')) {
                                        router.delete(`/matches/${match.id}`);
                                    }
                                }}
                                className="p-2 hover:bg-red-500/20 text-red-400 hover:text-red-500 rounded-lg transition-colors"
                                title="Eliminar Partido"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>

                            <Link 
                                href={`/matches/${match.id}`}
                                className="p-2 hover:bg-indigo-500/20 text-indigo-400 hover:text-indigo-500 rounded-lg transition-colors"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                                </svg>
                            </Link>
                        </div>
                    </div>
                ))}

                {data.length === 0 && (
                    <div className="glass-card p-12 text-center">
                        <p className="text-lg" style={{ color: '#94a3b8' }}>No se encontraron partidos con los filtros seleccionados</p>
                    </div>
                )}
            </div>

            {/* Pagination */}
            {matches?.links && (
                <div className="flex justify-center gap-2 mt-6">
                    {matches.links.map((link, i) => (
                        <Link
                            key={i}
                            href={link.url || '#'}
                            className="px-3 py-2 rounded-lg text-sm"
                            style={{
                                background: link.active ? 'rgba(99, 102, 241, 0.3)' : 'rgba(30, 27, 75, 0.5)',
                                color: link.active ? '#818cf8' : '#94a3b8',
                                border: `1px solid ${link.active ? 'rgba(99, 102, 241, 0.4)' : 'rgba(51, 65, 85, 0.3)'}`,
                                pointerEvents: link.url ? 'auto' : 'none',
                                opacity: link.url ? 1 : 0.5,
                            }}
                            dangerouslySetInnerHTML={{ __html: link.label }}
                        />
                    ))}
                </div>
            )}
        </DashboardLayout>
    );
}
