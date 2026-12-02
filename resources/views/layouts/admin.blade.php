<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Панель администратора')</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Segoe UI, Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background-color: #f1f2f6; display: flex; min-height: 100vh; }
        .admin-sidebar { width: 250px; background: #1e272e; color: #d2dae2; display: flex; flex-direction: column; }
        .sidebar-header { padding: 20px; font-size: 18px; font-weight: bold; color: white; border-bottom: 1px solid #2f3542; display: flex; align-items: center; gap: 10px; }
        .sidebar-menu { list-style: none; padding: 0; margin: 20px 0; }
        .sidebar-menu li a { display: block; padding: 12px 20px; color: #d2dae2; text-decoration: none; font-size: 14px; border-left: 4px solid transparent; }
        .sidebar-menu li a:hover, .sidebar-menu li a.active { background: #2f3542; color: #00d2d3; border-left-color: #00d2d3; }
        .sidebar-badge { background: #ff4757; color: white; padding: 2px 8px; border-radius: 10px; font-size: 11px; float: right; }
        .admin-main { flex: 1; display: flex; flex-direction: column; }
        .admin-topbar { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e1e2e6; }
        .admin-content { padding: 30px; flex: 1; }
        .card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .alert-success { background: #d4edda; color: #155724; padding: 12px; border-radius: 4px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f8f9fa; }
        .btn { padding: 8px 14px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 13px; display: inline-block; }
        .table-responsive { width: 100%; overflow-x: auto; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-control { width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
    </style>
</head>
<body>
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <span style="color: #ff4757;">⚙</span> Админ-панель
        </div>
        <ul class="sidebar-menu">
            <li><a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">📰 Управление постами</a></li>
            <li>
                @php
                    $pendingCount = \App\Models\Comment::where('is_approved', false)->count();
                @endphp
                <a href="{{ route('admin.comments.index') }}" class="{{ request()->routeIs('admin.comments.*') ? 'active' : '' }}">
                    💬 Модерация комментариев
                    @if($pendingCount > 0)
                        <span class="sidebar-badge">{{ $pendingCount }}</span>
                    @endif
                </a>
            </li>
            <li style="margin-top: 30px; border-top: 1px solid #2f3542;"><a href="{{ route('posts.index') }}">← Вернуться на сайт</a></li>
        </ul>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div>Администратор: <strong>{{ auth()->user()->name ?? 'Администратор' }}</strong></div>
            <div><a href="{{ route('posts.index') }}" style="color: #576574; text-decoration: none; font-size: 14px;">Перейти к блогу</a></div>
        </header>

        <main class="admin-content">
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
