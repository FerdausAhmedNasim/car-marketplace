{{-- resources/views/admin/dashboard.blade.php --}}
<x-app-layout>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');

    .dash-root {
        font-family: 'Inter', sans-serif;
        background: #0a0e1a;
        min-height: 100vh;
        color: #e2e8f0;
    }

    /* ── Sidebar ── */
    .sidebar {
        position: fixed;
        top: 0; left: 0;
        width: 260px;
        height: 100vh;
        background: linear-gradient(180deg, #111827 0%, #0d1320 100%);
        border-right: 1px solid rgba(255,255,255,0.06);
        display: flex;
        flex-direction: column;
        z-index: 100;
        overflow-y: auto;
    }

    .sidebar-logo {
        padding: 28px 24px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }

    .logo-icon {
        width: 40px; height: 40px;
        background: linear-gradient(135deg, #ef4444, #b91c1c);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        box-shadow: 0 4px 20px rgba(239,68,68,0.35);
        flex-shrink: 0;
    }

    .logo-text { font-size: 18px; font-weight: 800; color: #fff; letter-spacing: -0.3px; }
    .logo-text span { color: #ef4444; }

    .sidebar-section-label {
        font-size: 10px; font-weight: 600;
        color: #4b5563; letter-spacing: 1.2px;
        text-transform: uppercase;
        padding: 20px 24px 8px;
    }

    .sidebar-nav { padding: 0 12px; }

    .nav-item {
        display: flex; align-items: center; gap: 12px;
        padding: 10px 14px; border-radius: 10px;
        color: #6b7280; font-size: 14px; font-weight: 500;
        text-decoration: none; cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 2px;
    }

    .nav-item:hover { background: rgba(255,255,255,0.06); color: #e5e7eb; }
    .nav-item.active {
        background: rgba(239,68,68,0.15);
        color: #ef4444;
        border: 1px solid rgba(239,68,68,0.2);
    }

    .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; }

    .nav-badge {
        margin-left: auto;
        background: #ef4444;
        color: #fff;
        font-size: 10px; font-weight: 700;
        padding: 1px 7px; border-radius: 20px;
    }

    .sidebar-bottom {
        margin-top: auto;
        padding: 16px 12px;
        border-top: 1px solid rgba(255,255,255,0.06);
    }

    .user-card {
        display: flex; align-items: center; gap: 10px;
        padding: 10px 12px; border-radius: 10px;
        background: rgba(255,255,255,0.04);
    }

    .user-avatar {
        width: 36px; height: 36px;
        background: linear-gradient(135deg, #ef4444, #7c3aed);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 700; color: #fff;
        flex-shrink: 0;
    }

    .user-name { font-size: 13px; font-weight: 600; color: #e5e7eb; }
    .user-role { font-size: 11px; color: #6b7280; }

    /* ── Main area ── */
    .main-area {
        margin-left: 260px;
        min-height: 100vh;
        display: flex; flex-direction: column;
    }

    /* ── Topbar ── */
    .topbar {
        padding: 20px 32px;
        display: flex; align-items: center; justify-content: space-between;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        background: rgba(10,14,26,0.8);
        backdrop-filter: blur(12px);
        position: sticky; top: 0; z-index: 50;
    }

    .topbar-title { font-size: 22px; font-weight: 800; color: #fff; letter-spacing: -0.4px; }
    .topbar-sub { font-size: 13px; color: #6b7280; margin-top: 1px; }

    .topbar-right { display: flex; align-items: center; gap: 12px; }

    .btn-icon {
        width: 38px; height: 38px;
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; transition: all 0.2s;
        color: #9ca3af;
        position: relative;
    }
    .btn-icon:hover { background: rgba(255,255,255,0.1); color: #fff; }
    .btn-icon svg { width: 17px; height: 17px; }

    .notif-dot {
        position: absolute; top: 7px; right: 7px;
        width: 7px; height: 7px;
        background: #ef4444; border-radius: 50%;
        border: 1.5px solid #0a0e1a;
    }

    .btn-primary {
        display: flex; align-items: center; gap: 8px;
        padding: 9px 18px;
        background: linear-gradient(135deg, #ef4444, #b91c1c);
        color: #fff; font-size: 13px; font-weight: 600;
        border-radius: 10px; cursor: pointer;
        transition: all 0.2s; border: none;
        box-shadow: 0 4px 14px rgba(239,68,68,0.35);
    }
    .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(239,68,68,0.45); }
    .btn-primary svg { width: 16px; height: 16px; }

    /* ── Content ── */
    .content { padding: 28px 32px; flex: 1; }

    /* ── KPI Cards ── */
    .kpi-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 24px; }

    .kpi-card {
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 16px;
        padding: 22px;
        transition: all 0.3s;
        position: relative; overflow: hidden;
    }
    .kpi-card::before {
        content: '';
        position: absolute; top: 0; left: 0; right: 0;
        height: 2px;
        opacity: 0; transition: opacity 0.3s;
    }
    .kpi-card:hover { background: rgba(255,255,255,0.07); transform: translateY(-2px); }
    .kpi-card:hover::before { opacity: 1; }

    .kpi-card.blue::before { background: linear-gradient(90deg, #3b82f6, #1d4ed8); }
    .kpi-card.green::before { background: linear-gradient(90deg, #10b981, #059669); }
    .kpi-card.red::before { background: linear-gradient(90deg, #ef4444, #b91c1c); }
    .kpi-card.purple::before { background: linear-gradient(90deg, #8b5cf6, #6d28d9); }

    .kpi-top { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 14px; }
    .kpi-label { font-size: 12px; font-weight: 600; color: #6b7280; letter-spacing: 0.5px; text-transform: uppercase; }
    .kpi-icon { width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; }
    .kpi-icon svg { width: 18px; height: 18px; }
    .kpi-icon.blue { background: rgba(59,130,246,0.15); color: #3b82f6; }
    .kpi-icon.green { background: rgba(16,185,129,0.15); color: #10b981; }
    .kpi-icon.red { background: rgba(239,68,68,0.15); color: #ef4444; }
    .kpi-icon.purple { background: rgba(139,92,246,0.15); color: #8b5cf6; }

    .kpi-value { font-size: 32px; font-weight: 900; color: #fff; line-height: 1; letter-spacing: -1px; }
    .kpi-change { margin-top: 8px; font-size: 12px; color: #6b7280; }
    .kpi-change .up { color: #10b981; }
    .kpi-change .down { color: #ef4444; }

    /* ── Middle row ── */
    .mid-grid { display: grid; grid-template-columns: 1fr 340px; gap: 16px; margin-bottom: 24px; }

    /* Chart card */
    .card {
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 16px;
        overflow: hidden;
    }

    .card-header {
        padding: 18px 22px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        display: flex; align-items: center; justify-content: space-between;
    }

    .card-title { font-size: 15px; font-weight: 700; color: #fff; display: flex; align-items: center; gap: 8px; }
    .card-title-dot { width: 8px; height: 8px; border-radius: 50%; background: #ef4444; }

    .card-body { padding: 22px; }

    .period-tabs { display: flex; gap: 4px; background: rgba(255,255,255,0.05); border-radius: 8px; padding: 3px; }
    .period-tab {
        padding: 4px 12px; font-size: 12px; font-weight: 500;
        border-radius: 6px; cursor: pointer; color: #6b7280;
        transition: all 0.2s;
    }
    .period-tab.active { background: rgba(239,68,68,0.2); color: #ef4444; }

    /* Bar chart */
    .bar-chart { display: flex; align-items: flex-end; gap: 6px; height: 180px; padding-bottom: 28px; position: relative; }
    .bar-wrap { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 6px; height: 100%; justify-content: flex-end; }
    .bar {
        width: 100%; border-radius: 6px 6px 0 0;
        background: linear-gradient(180deg, #ef4444 0%, rgba(185,28,28,0.6) 100%);
        position: relative; transition: all 0.3s; min-height: 4px;
        cursor: pointer;
    }
    .bar:hover { filter: brightness(1.25); }
    .bar.inactive { background: linear-gradient(180deg, #374151 0%, #1f2937 100%); }
    .bar-label { font-size: 10px; color: #4b5563; font-weight: 500; position: absolute; bottom: -22px; left: 50%; transform: translateX(-50%); white-space: nowrap; }

    /* Donut */
    .donut-wrap { display: flex; flex-direction: column; align-items: center; padding: 12px 0; }
    .donut-svg { width: 140px; height: 140px; }
    .donut-legend { width: 100%; margin-top: 16px; display: flex; flex-direction: column; gap: 8px; }
    .legend-row { display: flex; align-items: center; gap: 8px; }
    .legend-dot { width: 10px; height: 10px; border-radius: 3px; flex-shrink: 0; }
    .legend-label { font-size: 12px; color: #9ca3af; flex: 1; }
    .legend-val { font-size: 13px; font-weight: 700; color: #e5e7eb; }

    /* ── Bottom row ── */
    .bottom-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    /* Table */
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table th {
        font-size: 11px; font-weight: 600; color: #4b5563;
        text-transform: uppercase; letter-spacing: 0.5px;
        padding: 10px 16px; text-align: left;
        background: rgba(255,255,255,0.03);
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }
    .data-table td {
        padding: 12px 16px;
        border-bottom: 1px solid rgba(255,255,255,0.04);
        font-size: 13px; color: #d1d5db;
        vertical-align: middle;
    }
    .data-table tr:last-child td { border-bottom: none; }
    .data-table tr:hover td { background: rgba(255,255,255,0.02); }

    .car-thumb { width: 38px; height: 28px; background: #1f2937; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 16px; }
    .car-name { font-weight: 600; color: #fff; font-size: 13px; }
    .car-meta { font-size: 11px; color: #6b7280; margin-top: 1px; }

    .badge {
        display: inline-flex; align-items: center;
        padding: 3px 9px; border-radius: 20px;
        font-size: 11px; font-weight: 600;
    }
    .badge-green { background: rgba(16,185,129,0.15); color: #10b981; }
    .badge-yellow { background: rgba(245,158,11,0.15); color: #f59e0b; }
    .badge-slate { background: rgba(100,116,139,0.15); color: #94a3b8; }
    .badge-red { background: rgba(239,68,68,0.15); color: #ef4444; }

    /* Inquiry list */
    .inq-item { padding: 14px 20px; border-bottom: 1px solid rgba(255,255,255,0.04); transition: background 0.2s; }
    .inq-item:hover { background: rgba(255,255,255,0.02); }
    .inq-item:last-child { border-bottom: none; }
    .inq-avatar {
        width: 36px; height: 36px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 700; color: #fff; flex-shrink: 0;
    }
    .inq-name { font-size: 13px; font-weight: 600; color: #fff; }
    .inq-car { font-size: 12px; color: #6b7280; }
    .inq-time { font-size: 11px; color: #4b5563; }

    /* ── Responsive ── */
    @media (max-width: 1100px) {
        .kpi-grid { grid-template-columns: repeat(2,1fr); }
        .mid-grid { grid-template-columns: 1fr; }
        .bottom-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 768px) {
        .sidebar { transform: translateX(-100%); }
        .main-area { margin-left: 0; }
    }
</style>

<div class="dash-root">

    {{-- ════════════ SIDEBAR ════════════ --}}
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon">🚗</div>
            <div class="logo-text">Car<span>Hub</span>BD</div>
        </div>

        <p class="sidebar-section-label">Main Menu</p>
        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="nav-item active">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>

            {{-- Off --}}
            {{-- <a href="{{ route('admin.cars.index') ?? '#' }}" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                All Cars
                <span class="nav-badge">{{ $stats['total_cars'] }}</span>
            </a> --}}
            <a href="#" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add New Car
            </a>
            <a href="#" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                Inquiries
                <span class="nav-badge">{{ count($recentInquiries) }}</span>
            </a>
        </nav>

        <p class="sidebar-section-label">Management</p>
        <nav class="sidebar-nav">
            <a href="#" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Users
            </a>
            <a href="#" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Reports
            </a>
            <a href="#" class="nav-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Settings
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="user-card">
                <div class="user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                <div>
                    <div class="user-name">{{ Str::limit(auth()->user()->name, 18) }}</div>
                    <div class="user-role">Administrator</div>
                </div>
            </div>
        </div>
    </aside>

    {{-- ════════════ MAIN ════════════ --}}
    <div class="main-area">

        {{-- Topbar --}}
        <header class="topbar">
            <div>
                <div class="topbar-title">Dashboard</div>
                <div class="topbar-sub">{{ now()->format('l, F j, Y') }}</div>
            </div>
            <div class="topbar-right">
                <div class="btn-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <div class="btn-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span class="notif-dot"></span>
                </div>
                <button class="btn-primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Car
                </button>
            </div>
        </header>

        {{-- Content --}}
        <div class="content">

            {{-- ── KPI Cards ── --}}
            <div class="kpi-grid">
                {{-- Total Cars --}}
                <div class="kpi-card blue">
                    <div class="kpi-top">
                        <div class="kpi-label">Total Cars</div>
                        <div class="kpi-icon blue">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                    </div>
                    <div class="kpi-value">{{ number_format($stats['total_cars']) }}</div>
                    <div class="kpi-change"><span class="up">↑ 12%</span> গত মাসের তুলনায়</div>
                </div>

                {{-- Available --}}
                <div class="kpi-card green">
                    <div class="kpi-top">
                        <div class="kpi-label">Available</div>
                        <div class="kpi-icon green">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                    <div class="kpi-value" style="color:#10b981;">{{ number_format($stats['available_cars']) }}</div>
                    <div class="kpi-change">বিক্রয়ের জন্য প্রস্তুত</div>
                </div>

                {{-- Sold --}}
                <div class="kpi-card red">
                    <div class="kpi-top">
                        <div class="kpi-label">Sold</div>
                        <div class="kpi-icon red">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                    </div>
                    <div class="kpi-value" style="color:#ef4444;">{{ number_format($stats['sold_cars']) }}</div>
                    <div class="kpi-change">
                        {{ $stats['total_cars'] > 0 ? round(($stats['sold_cars'] / $stats['total_cars']) * 100) : 0 }}% conversion rate
                    </div>
                </div>

                {{-- Total Users --}}
                <div class="kpi-card purple">
                    <div class="kpi-top">
                        <div class="kpi-label">Total Users</div>
                        <div class="kpi-icon purple">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                    </div>
                    <div class="kpi-value" style="color:#8b5cf6;">{{ number_format($stats['total_users']) }}</div>
                    <div class="kpi-change"><span class="up">↑ 8%</span> এই সপ্তাহে নতুন</div>
                </div>
            </div>

            {{-- ── Mid Row: Bar Chart + Donut ── --}}
            <div class="mid-grid">

                {{-- Bar Chart --}}
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            <span class="card-title-dot"></span>
                            Sales Overview
                        </div>
                        <div class="period-tabs">
                            <div class="period-tab active">7D</div>
                            <div class="period-tab">30D</div>
                            <div class="period-tab">3M</div>
                        </div>
                    </div>
                    <div class="card-body">
                        @php
                            $chartData = [
                                ['day' => 'Mon', 'h' => 55, 'active' => false],
                                ['day' => 'Tue', 'h' => 80, 'active' => false],
                                ['day' => 'Wed', 'h' => 45, 'active' => false],
                                ['day' => 'Thu', 'h' => 95, 'active' => false],
                                ['day' => 'Fri', 'h' => 65, 'active' => false],
                                ['day' => 'Sat', 'h' => 110, 'active' => true],
                                ['day' => 'Sun', 'h' => 70, 'active' => false],
                            ];
                        @endphp
                        <div class="bar-chart">
                            @foreach($chartData as $d)
                            <div class="bar-wrap">
                                <div class="bar {{ $d['active'] ? '' : 'inactive' }}" style="height: {{ $d['h'] }}px;">
                                    <span class="bar-label">{{ $d['day'] }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div style="margin-top: 20px; display: flex; gap: 16px;">
                            <div style="flex:1; background: rgba(239,68,68,0.08); border-radius: 12px; padding: 14px;">
                                <div style="font-size:11px;color:#6b7280;font-weight:600;text-transform:uppercase;">This Week</div>
                                <div style="font-size:22px;font-weight:900;color:#fff;letter-spacing:-0.5px;margin-top:4px;">৳ 1.2M</div>
                            </div>
                            <div style="flex:1; background: rgba(16,185,129,0.08); border-radius: 12px; padding: 14px;">
                                <div style="font-size:11px;color:#6b7280;font-weight:600;text-transform:uppercase;">Avg / Day</div>
                                <div style="font-size:22px;font-weight:900;color:#10b981;letter-spacing:-0.5px;margin-top:4px;">৳ 171K</div>
                            </div>
                            <div style="flex:1; background: rgba(59,130,246,0.08); border-radius: 12px; padding: 14px;">
                                <div style="font-size:11px;color:#6b7280;font-weight:600;text-transform:uppercase;">Best Day</div>
                                <div style="font-size:22px;font-weight:900;color:#3b82f6;letter-spacing:-0.5px;margin-top:4px;">Saturday</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Donut + Legend --}}
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            <span class="card-title-dot" style="background:#8b5cf6;"></span>
                            Stock by Brand
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="donut-wrap">
                            <svg class="donut-svg" viewBox="0 0 120 120">
                                {{-- Toyota 40% --}}
                                <circle cx="60" cy="60" r="48" fill="none" stroke="#1f2937" stroke-width="14"/>
                                <circle cx="60" cy="60" r="48" fill="none" stroke="#ef4444" stroke-width="14"
                                    stroke-dasharray="{{ 40 * 3.016 }} 301.6"
                                    stroke-dashoffset="0" stroke-linecap="round"
                                    transform="rotate(-90 60 60)"/>
                                {{-- Honda 25% --}}
                                <circle cx="60" cy="60" r="48" fill="none" stroke="#3b82f6" stroke-width="14"
                                    stroke-dasharray="{{ 25 * 3.016 }} 301.6"
                                    stroke-dashoffset="{{ -40 * 3.016 }}" stroke-linecap="round"
                                    transform="rotate(-90 60 60)"/>
                                {{-- Nissan 20% --}}
                                <circle cx="60" cy="60" r="48" fill="none" stroke="#8b5cf6" stroke-width="14"
                                    stroke-dasharray="{{ 20 * 3.016 }} 301.6"
                                    stroke-dashoffset="{{ -(40+25) * 3.016 }}" stroke-linecap="round"
                                    transform="rotate(-90 60 60)"/>
                                {{-- Others 15% --}}
                                <circle cx="60" cy="60" r="48" fill="none" stroke="#374151" stroke-width="14"
                                    stroke-dasharray="{{ 15 * 3.016 }} 301.6"
                                    stroke-dashoffset="{{ -(40+25+20) * 3.016 }}" stroke-linecap="round"
                                    transform="rotate(-90 60 60)"/>
                                <text x="60" y="55" text-anchor="middle" font-size="18" font-weight="800" fill="#fff">{{ $stats['total_cars'] }}</text>
                                <text x="60" y="70" text-anchor="middle" font-size="9" fill="#6b7280">total</text>
                            </svg>
                            <div class="donut-legend">
                                <div class="legend-row">
                                    <div class="legend-dot" style="background:#ef4444;"></div>
                                    <div class="legend-label">Toyota</div>
                                    <div class="legend-val">40%</div>
                                </div>
                                <div class="legend-row">
                                    <div class="legend-dot" style="background:#3b82f6;"></div>
                                    <div class="legend-label">Honda</div>
                                    <div class="legend-val">25%</div>
                                </div>
                                <div class="legend-row">
                                    <div class="legend-dot" style="background:#8b5cf6;"></div>
                                    <div class="legend-label">Nissan</div>
                                    <div class="legend-val">20%</div>
                                </div>
                                <div class="legend-row">
                                    <div class="legend-dot" style="background:#374151;"></div>
                                    <div class="legend-label">Others</div>
                                    <div class="legend-val">15%</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Bottom Row: Recent Cars Table + Inquiries ── --}}
            <div class="bottom-grid">

                {{-- Recent Cars Table --}}
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            <span class="card-title-dot"></span>
                            Recent Cars
                        </div>
                        <a href="#" style="font-size:12px;color:#ef4444;font-weight:600;text-decoration:none;">View all →</a>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Car</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Added</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentCars as $car)
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <div class="car-thumb">🚗</div>
                                        <div>
                                            <div class="car-name">{{ Str::limit($car->title, 22) }}</div>
                                            <div class="car-meta">{{ $car->brand ?? '—' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-weight:700;color:#fff;">৳ {{ number_format($car->price) }}</td>
                                <td>
                                    @php $s = $car->status ?? 'available'; @endphp
                                    <span class="badge {{ $s === 'available' ? 'badge-green' : ($s === 'sold' ? 'badge-red' : 'badge-yellow') }}">
                                        {{ ucfirst($s) }}
                                    </span>
                                </td>
                                <td style="color:#6b7280;">{{ $car->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" style="text-align:center;color:#4b5563;padding:32px;">কোনো গাড়ি নেই।</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Recent Inquiries --}}
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            <span class="card-title-dot" style="background:#3b82f6;"></span>
                            Recent Inquiries
                        </div>
                        <a href="#" style="font-size:12px;color:#3b82f6;font-weight:600;text-decoration:none;">View all →</a>
                    </div>
                    @php
                        $avatarColors = ['#ef4444','#3b82f6','#8b5cf6','#10b981','#f59e0b'];
                    @endphp
                    @forelse($recentInquiries as $i => $inquiry)
                    <div class="inq-item">
                        <div style="display:flex;align-items:flex-start;gap:12px;">
                            <div class="inq-avatar" style="background:{{ $avatarColors[$i % 5] }};">
                                {{ strtoupper(substr($inquiry->name, 0, 1)) }}
                            </div>
                            <div style="flex:1;min-width:0;">
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                                    <div class="inq-name">{{ $inquiry->name }}</div>
                                    <div class="inq-time">{{ $inquiry->created_at->diffForHumans() }}</div>
                                </div>
                                <div class="inq-car">
                                    Interested in <span style="color:#ef4444;font-weight:600;">{{ $inquiry->car->title ?? 'N/A' }}</span>
                                </div>
                                @if($inquiry->message)
                                <div style="margin-top:6px;font-size:12px;color:#6b7280;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                    {{ $inquiry->message }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div style="padding:40px;text-align:center;color:#4b5563;">কোনো inquiry নেই।</div>
                    @endforelse
                </div>
            </div>

            {{-- Footer row --}}
            <div style="margin-top:24px;padding-top:16px;border-top:1px solid rgba(255,255,255,0.05);display:flex;justify-content:space-between;align-items:center;">
                <span style="font-size:12px;color:#4b5563;">Real-time data • CarHubBD Admin</span>
                <span style="font-size:12px;color:#4b5563;">Last sync: {{ now()->format('M d, Y h:i A') }}</span>
            </div>

        </div>{{-- /content --}}
    </div>{{-- /main-area --}}
</div>{{-- /dash-root --}}
</x-app-layout>