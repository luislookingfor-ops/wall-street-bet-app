import DashboardLayout from '../../Layouts/DashboardLayout';
import { Head, Link, router } from '@inertiajs/react';

export default function PredictionsIndex({ predictions, leagues, filters }) {
    const data = predictions?.data || [];

    const handleFilter = (key, value) => {
        router.get('/predictions', { ...filters, [key]: value || undefined }, {
            preserveState: true, preserveScroll: true,
        });
    };

    return (
        <DashboardLayout title="Predicciones">
            <Head title="Predicciones" />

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
                <Link href="/predictions/compare"
                    className="ml-auto px-4 py-2 rounded-lg text-sm font-medium"
                    style={{
                        background: 'linear-gradient(135deg, #6366f1, #06b6d4)',
                        color: '#fff',
                    }}>
                    📈 Ver Comparativa
                </Link>
            </div>

            {/* Predictions Grid */}
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                {data.map((pred, idx) => (
                    <div key={pred.id}
                        className="glass-card p-5 animate-fade-in-up"
                        style={{ animationDelay: `${idx * 0.05}s` }}>
                        {/* Match Info */}
                        <div className="flex items-center justify-between mb-3">
                            <span className="badge badge-info text-xs">{pred.match?.league?.name}</span>
                            {pred.was_correct !== null && pred.was_correct !== undefined && (
                                <span className={`badge ${pred.was_correct ? 'badge-success' : 'badge-danger'}`}>
                                    {pred.was_correct ? '✓ Acertó' : '✗ Falló'}
                                </span>
                            )}
                        </div>

                        <p className="font-semibold text-sm mb-3">
                            {pred.match?.home_team?.name} vs {pred.match?.away_team?.name}
                        </p>

                        {/* Actual result */}
                        {pred.match?.status === 'finished' && (
                            <div className="text-center mb-3 py-2 rounded-lg"
                                style={{ background: 'rgba(99, 102, 241, 0.1)' }}>
                                <span className="text-2xl font-black gradient-text">
                                    {pred.match?.home_goals} - {pred.match?.away_goals}
                                </span>
                            </div>
                        )}

                        {/* Probabilities */}
                        <div className="space-y-2">
                            <div>
                                <div className="flex justify-between text-xs mb-1">
                                    <span style={{ color: '#94a3b8' }}>Local</span>
                                    <span style={{ color: '#10b981' }}>{pred.home_win_prob}%</span>
                                </div>
                                <div className="prob-bar">
                                    <div className="prob-bar-fill" style={{ width: `${pred.home_win_prob}%`, background: '#10b981' }}></div>
                                </div>
                            </div>
                            <div>
                                <div className="flex justify-between text-xs mb-1">
                                    <span style={{ color: '#94a3b8' }}>Empate</span>
                                    <span style={{ color: '#f59e0b' }}>{pred.draw_prob}%</span>
                                </div>
                                <div className="prob-bar">
                                    <div className="prob-bar-fill" style={{ width: `${pred.draw_prob}%`, background: '#f59e0b' }}></div>
                                </div>
                            </div>
                            <div>
                                <div className="flex justify-between text-xs mb-1">
                                    <span style={{ color: '#94a3b8' }}>Visitante</span>
                                    <span style={{ color: '#ef4444' }}>{pred.away_win_prob}%</span>
                                </div>
                                <div className="prob-bar">
                                    <div className="prob-bar-fill" style={{ width: `${pred.away_win_prob}%`, background: '#ef4444' }}></div>
                                </div>
                            </div>
                        </div>

                        <p className="text-xs mt-3" style={{ color: '#64748b' }}>
                            Predicción: {pred.predicted_home_goals} - {pred.predicted_away_goals} goles
                        </p>
                    </div>
                ))}
            </div>

            {data.length === 0 && (
                <div className="glass-card p-12 text-center">
                    <p className="text-lg" style={{ color: '#94a3b8' }}>No se encontraron predicciones.</p>
                </div>
            )}

            {/* Pagination */}
            {predictions?.links && (
                <div className="flex justify-center gap-2 mt-6">
                    {predictions.links.map((link, i) => (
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
