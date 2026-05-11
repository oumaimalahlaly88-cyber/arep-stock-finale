<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AREP Stock — @yield('title', 'Gestion de Stock')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --arep-blue: #0A1C3A;
            --arep-blue-dark: #051428;
            --arep-blue-light: #0F2A4F;
            --arep-gold: #C8A951;
            --sidebar-bg: #0A1C3A;
            --sidebar-width: 240px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
        }
        
        .arep-header {
            background: #0A1C3A;
            border-bottom: 3px solid #C8A951;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .arep-header-inner {
            max-width: 100%;
            margin: 0 auto;
            padding: 6px 25px;
        }
        
        .arep-layout {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        
        .arep-left {
            flex: 1;
            text-align: left;
        }
        
        .arep-left .org-main {
            font-size: 12px;
            font-weight: 700;
            color: white;
            letter-spacing: 0.5px;
        }
        
        .arep-left .org-region {
            font-size: 10px;
            color: #C8A951;
            margin-top: 3px;
        }
        
        .arep-center {
            flex: 0 0 auto;
        }
        
        .navbar-logo {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .navbar-logo img {
            height: 55px;
            width: auto;
            object-fit: contain;
        }
        
        .arep-right {
            flex: 1;
            text-align: right;
        }
        
        .user-card {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,0.1);
            padding: 4px 12px;
            border-radius: 40px;
        }
        
        .user-avatar {
            width: 32px;
            height: 32px;
            background: #C8A951;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #0A1C3A;
            font-size: 12px;
        }
        
        .user-details {
            text-align: left;
        }
        
        .user-name {
            color: white;
            font-size: 12px;
            font-weight: 600;
        }
        
        .user-role {
            color: #C8A951;
            font-size: 9px;
        }
        
        .logout-btn {
            background: rgba(255,255,255,0.15);
            border: none;
            color: white;
            padding: 4px 8px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 10px;
            transition: 0.2s;
            margin-left: 5px;
        }
        
        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }
        
        .arep-divisions {
            background: rgba(0,0,0,0.2);
            padding: 4px 25px;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            border-top: 1px solid rgba(255,255,255,0.1);
            justify-content: center;
        }
        
        .arep-divisions span {
            font-size: 10px;
            color: rgba(255,255,255,0.7);
        }
        
        .app-layout {
            display: flex;
            min-height: calc(100vh - 88px);
        }
        
        .sidebar {
            width: var(--sidebar-width);
            background: #0A1C3A;
            min-height: 100%;
            position: fixed;
            left: 0;
            top: 88px;
            bottom: 0;
            z-index: 99;
            display: flex;
            flex-direction: column;
            transition: all 0.25s ease;
            box-shadow: 2px 0 8px rgba(0,0,0,0.1);
        }
        
        .sidebar-header {
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-brand .brand-name {
            font-size: 14px;
            font-weight: 800;
            color: var(--arep-gold);
        }
        
        .sidebar-brand .brand-sub {
            font-size: 9px;
            color: rgba(255,255,255,0.5);
        }
        
        .sidebar-nav {
            flex: 1;
            padding: 10px 0;
        }
        
        .nav-section {
            padding: 6px 15px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            color: rgba(255,255,255,0.3);
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 7px 15px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.25s ease;
            margin: 2px 8px;
            border-radius: 6px;
            font-size: 12px;
        }
        
        .nav-item:hover, .nav-item.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .nav-item i {
            width: 18px;
            font-size: 13px;
        }
        
        .sidebar-footer {
            padding: 12px 15px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        
        .user-info-sidebar {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }
        
        .user-avatar-sidebar {
            width: 32px;
            height: 32px;
            background: #C8A951;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #0A1C3A;
            font-size: 12px;
        }
        
        .user-name-sidebar {
            color: white;
            font-size: 12px;
            font-weight: 600;
        }
        
        .user-role-sidebar {
            color: #C8A951;
            font-size: 9px;
        }
        
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            min-height: 100vh;
        }
        
        .topbar {
            background: white;
            padding: 10px 25px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 88px;
            z-index: 50;
        }
        
        .topbar h1 {
            font-size: 18px;
            font-weight: 700;
            margin: 0;
            color: #1e293b;
        }
        
        .page-content {
            padding: 20px;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
            border: none;
            font-size: 13px;
        }
        
        .btn-primary {
            background: #0A1C3A;
            color: white;
        }
        
        .btn-primary:hover {
            background: #051428;
        }
        
        .btn-outline {
            background: transparent;
            border: 1px solid #0A1C3A;
            color: #0A1C3A;
        }
        
        .btn-outline:hover {
            background: #0A1C3A;
            color: white;
        }
        
        .btn-danger {
            background: #ef4444;
            color: white;
        }
        
        .btn-danger:hover {
            background: #dc2626;
        }
        
        .btn-sm {
            padding: 4px 8px;
            font-size: 11px;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .card-header {
            padding: 12px 18px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .card-title {
            font-weight: 700;
            flex: 1;
            font-size: 14px;
        }
        
        .table-wrapper {
            overflow-x: auto;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th, .data-table td {
            padding: 10px 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }
        
        .data-table th {
            background: #f8fafc;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            color: #64748b;
        }
        
        .badge {
            display: inline-flex;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }
        
        .badge-success { background: rgba(16,185,129,0.1); color: #059669; }
        .badge-danger { background: rgba(239,68,68,0.1); color: #dc2626; }
        .badge-warning { background: rgba(245,158,11,0.1); color: #d97706; }
        .badge-info { background: rgba(59,130,246,0.1); color: #2563eb; }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: #0A1C3A;
        }
        
        .stat-label {
            font-size: 11px;
            color: #64748b;
        }
        
        .sidebar-toggle {
            display: none;
        }
        
        .stock-bar {
            height: 5px;
            background: #e2e8f0;
            border-radius: 3px;
            width: 70px;
        }
        
        .stock-bar-fill {
            height: 100%;
            border-radius: 3px;
        }
        
        .stock-bar-fill.high { background: #10b981; }
        .stock-bar-fill.medium { background: #f59e0b; }
        .stock-bar-fill.low { background: #ef4444; }
        
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                top: 0;
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar-toggle {
                display: block;
                background: transparent;
                border: none;
                font-size: 20px;
                cursor: pointer;
            }
            .arep-layout {
                flex-direction: column;
                gap: 8px;
                text-align: center;
            }
            .arep-left {
                text-align: center;
                order: 1;
            }
            .arep-center {
                order: 2;
            }
            .arep-right {
                text-align: center;
                order: 3;
            }
            .user-card {
                display: inline-flex;
            }
            .arep-divisions {
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<div class="arep-header">
    <div class="arep-header-inner">
        <div class="arep-layout">
            <div class="arep-left">
                <div class="org-main">Agence Régionale d'Exécution des Projets</div>
                <div class="org-region">Région Dakhla Oued Ed-Dahab</div>
            </div>
            
            <div class="arep-center">
                <div class="navbar-logo">
                    <img src="{{ asset('images/logo-navbar.png') }}" alt="AREP Logo">
                </div>
            </div>
            
            <div class="arep-right">
                <div class="user-card">
                    <div class="user-avatar">
                        {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                    </div>
                    <div class="user-details">
                        <div class="user-name">{{ Auth::user()->name ?? 'Utilisateur' }}</div>
                        <div class="user-role">{{ Auth::user()->role ?? '—' }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <div class="arep-divisions">
        <span><i class="fas fa-building"></i> Direction Générale</span>
        <span><i class="fas fa-file-alt"></i> Secrétariat Général</span>
        <span><i class="fas fa-users"></i> DRHMG</span>
        <span><i class="fas fa-chart-line"></i> DAE</span>
        <span><i class="fas fa-laptop"></i> DSIC</span>
        <span><i class="fas fa-warehouse"></i> Division Stock</span>
    </div>
</div>

<div class="app-layout">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <div class="brand-name">AREP Stock</div>
                <div class="brand-sub">Dakhla Oued Ed-Dahab</div>
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">Navigation</div>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Accueil
            </a>
            <a href="{{ route('articles.index') }}" class="nav-item {{ request()->routeIs('articles.*') ? 'active' : '' }}">
                <i class="fas fa-boxes"></i> Catalogue
            </a>
            <a href="{{ route('entrees.index') }}" class="nav-item {{ request()->routeIs('entrees.*') ? 'active' : '' }}">
                <i class="fas fa-arrow-down"></i> Entrées
            </a>
            <a href="{{ route('sorties.index') }}" class="nav-item {{ request()->routeIs('sorties.*') ? 'active' : '' }}">
                <i class="fas fa-arrow-up"></i> Sorties
            </a>
            
            <a href="{{ route('settings.index') }}" class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i> Paramètres
            </a>
            
            @if(Auth::user() && Auth::user()->role === 'Admin')
            <div class="nav-section">Administration</div>
            <a href="{{ route('fournisseurs.index') }}" class="nav-item {{ request()->routeIs('fournisseurs.*') ? 'active' : '' }}">
                <i class="fas fa-truck"></i> Fournisseurs
            </a>
            <a href="{{ route('divisions.index') }}" class="nav-item {{ request()->routeIs('divisions.*') ? 'active' : '' }}">
                <i class="fas fa-sitemap"></i> Divisions
            </a>
            <a href="{{ route('categories.index') }}" class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="fas fa-tags"></i> Catégories
            </a>
            <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Utilisateurs
            </a>
            @endif
        </nav>
        
        <div class="sidebar-footer">
            <div class="user-info-sidebar">
                <div class="user-avatar-sidebar">
                    {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                </div>
                <div>
                    <div class="user-name-sidebar">{{ Auth::user()->name ?? 'Utilisateur' }}</div>
                    <div class="user-role-sidebar">{{ Auth::user()->role ?? '—' }}</div>
                </div>
            </div>
        </div>
    </aside>

    <div class="main-content">
        <div class="topbar">
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <h1>@yield('title-page', 'Tableau de bord')</h1>
            <div></div>
        </div>
        <div class="page-content">
            @if(session('success'))
                <div style="background: #d1fae5; padding: 10px; border-radius: 8px; margin-bottom: 15px; color: #065f46; font-size: 13px;">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div style="background: #fee2e2; padding: 10px; border-radius: 8px; margin-bottom: 15px; color: #991b1b; font-size: 13px;">
                    {{ $errors->first() }}
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>

<script>
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    if(sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });
    }
</script>
@stack('scripts')
</body>
</html>