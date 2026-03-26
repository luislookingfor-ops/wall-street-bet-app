import { Link, usePage } from '@inertiajs/react';

const navItems = [
    { href: '/', label: 'Dashboard', icon: '📊' },
    { href: '/matches', label: 'Partidos', icon: '⚽' },
    { href: '/matches/create', label: 'Subir Estadísticas', icon: '📝' },
    { href: '/predictions', label: 'Predicciones', icon: '🤖' },
    { href: '/predictions/compare', label: 'Comparativa', icon: '📈' },
    { href: '/teams', label: 'Equipos', icon: '🏟️' },
];

export default function DashboardLayout({ children, title }) {
    const { url } = usePage();

    return (
        <div className="min-h-screen flex">
            {/* Sidebar */}
            <aside className="w-64 fixed inset-y-0 left-0 z-50 flex flex-col"
                style={{
                    background: 'linear-gradient(180deg, rgba(15, 10, 46, 0.95) 0%, rgba(30, 27, 75, 0.95) 100%)',
                    borderRight: '1px solid rgba(99, 102, 241, 0.15)',
                    backdropFilter: 'blur(20px)',
                }}>
                {/* Logo */}
                <div className="p-6 border-b" style={{ borderColor: 'rgba(99, 102, 241, 0.15)' }}>
                    <h1 className="text-xl font-bold gradient-text">⚽ Football AI</h1>
                    <p className="text-xs mt-1" style={{ color: '#94a3b8' }}>Predictive Analytics Dashboard</p>
                </div>

                {/* Navigation */}
                <nav className="flex-1 p-4 space-y-1">
                    {navItems.map((item) => {
                        const isActive = url === item.href ||
                            (item.href !== '/' && url.startsWith(item.href));
                        return (
                            <Link
                                key={item.href}
                                href={item.href}
                                className={`nav-link flex items-center gap-3 text-sm font-medium ${isActive ? 'active' : ''}`}
                            >
                                <span className="text-lg">{item.icon}</span>
                                {item.label}
                            </Link>
                        );
                    })}
                </nav>

                {/* Model Status */}
                <div className="p-4 border-t" style={{ borderColor: 'rgba(99, 102, 241, 0.15)' }}>
                    <div className="glass-card p-3">
                        <div className="flex items-center gap-2 mb-2">
                            <div className="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                            <span className="text-xs font-medium" style={{ color: '#94a3b8' }}>Modelo Activo</span>
                        </div>
                        <p className="text-xs font-mono" style={{ color: '#818cf8' }}>XGBoost + RF v1</p>
                    </div>
                </div>
            </aside>

            {/* Main Content */}
            <main className="flex-1 ml-64">
                {/* Top Header */}
                <header className="sticky top-0 z-40 px-8 py-4 flex items-center justify-between"
                    style={{
                        background: 'rgba(15, 10, 46, 0.8)',
                        backdropFilter: 'blur(20px)',
                        borderBottom: '1px solid rgba(99, 102, 241, 0.1)',
                    }}>
                    <div>
                        <h2 className="text-lg font-bold">{title || 'Dashboard'}</h2>
                    </div>
                    <div className="flex items-center gap-4">
                        <span className="text-xs px-3 py-1 rounded-full"
                            style={{
                                background: 'rgba(6, 182, 212, 0.15)',
                                color: '#06b6d4',
                                border: '1px solid rgba(6, 182, 212, 0.3)',
                            }}>
                            🔄 Auto-Update: ON
                        </span>
                    </div>
                </header>

                {/* Page Content */}
                <div className="p-8">
                    {children}
                </div>
            </main>
        </div>
    );
}
