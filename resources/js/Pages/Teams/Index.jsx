import DashboardLayout from '../../Layouts/DashboardLayout';
import { Head, Link } from '@inertiajs/react';

export default function TeamsIndex({ teams }) {
    const data = teams?.data || [];

    return (
        <DashboardLayout title="Equipos">
            <Head title="Equipos" />

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                {data.map((team, idx) => (
                    <Link key={team.id} href={`/teams/${team.id}`}
                        className="glass-card p-5 block animate-fade-in-up"
                        style={{ animationDelay: `${idx * 0.04}s` }}>
                        <div className="flex items-center gap-3 mb-4">
                            <div className="w-12 h-12 rounded-xl flex items-center justify-center text-xl font-bold"
                                style={{
                                    background: 'linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(6, 182, 212, 0.2))',
                                    border: '1px solid rgba(99, 102, 241, 0.3)',
                                }}>
                                {team.short_name || team.name.substring(0, 2)}
                            </div>
                            <div>
                                <p className="font-bold text-sm">{team.name}</p>
                                <p className="text-xs" style={{ color: '#94a3b8' }}>{team.country}</p>
                            </div>
                        </div>

                        <div className="grid grid-cols-2 gap-2 mt-4">
                            <div className="p-2 rounded-lg text-center bg-indigo-500/5 border border-indigo-500/10">
                                <p className="text-sm font-bold text-indigo-400">{team.avg_goals || '0'}</p>
                                <p className="text-[10px] uppercase tracking-wider text-gray-500 font-bold">Goles</p>
                            </div>
                            <div className="p-2 rounded-lg text-center bg-red-500/5 border border-red-500/10">
                                <p className="text-sm font-bold text-red-400">{team.avg_cards || '0'}</p>
                                <p className="text-[10px] uppercase tracking-wider text-gray-500 font-bold">Tarjetas</p>
                            </div>
                            <div className="p-2 rounded-lg text-center bg-cyan-500/5 border border-cyan-500/10">
                                <p className="text-sm font-bold text-cyan-400">{team.avg_possession || '0'}%</p>
                                <p className="text-[10px] uppercase tracking-wider text-gray-500 font-bold">Posesión</p>
                            </div>
                            <div className="p-2 rounded-lg text-center bg-emerald-500/5 border border-emerald-500/10">
                                <p className="text-sm font-bold text-emerald-400">{team.avg_corners || '0'}</p>
                                <p className="text-[10px] uppercase tracking-wider text-gray-500 font-bold">Corners</p>
                            </div>
                            <div className="p-2 rounded-lg text-center bg-violet-500/5 border border-violet-500/10">
                                <p className="text-sm font-bold text-violet-400">{team.avg_shots_total || '0'}</p>
                                <p className="text-[10px] uppercase tracking-wider text-gray-500 font-bold">Tiros</p>
                            </div>
                            <div className="p-2 rounded-lg text-center bg-amber-500/5 border border-amber-500/10">
                                <p className="text-sm font-bold text-amber-400">{team.matches_played || 0}</p>
                                <p className="text-[10px] uppercase tracking-wider text-gray-500 font-bold">Partidos</p>
                            </div>
                        </div>
                    </Link>
                ))}
            </div>

            {data.length === 0 && (
                <div className="glass-card p-12 text-center">
                    <p className="text-lg" style={{ color: '#94a3b8' }}>No hay equipos registrados.</p>
                </div>
            )}
        </DashboardLayout>
    );
}
