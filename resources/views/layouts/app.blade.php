<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyBlog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; display: flex; min-height: 100vh; margin: 0; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 240px; background: #1e293b; color: white; padding: 24px 0; position: fixed; top: 0; left: 0; bottom: 0; display: flex; flex-direction: column; z-index: 100; }
        .sidebar .logo { font-size: 22px; font-weight: 800; padding: 0 24px 24px 24px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar .logo span { color: #818cf8; }
        .sidebar a { display: flex; align-items: center; gap: 10px; color: #cbd5e1; text-decoration: none; padding: 12px 24px; font-size: 14px; font-weight: 600; }
        .sidebar a:hover, .sidebar a.active { background: #4f46e5; color: white; }
        .sidebar .section-label { padding: 20px 24px 8px 24px; font-size: 11px; letter-spacing: 1px; color: #94a3b8; font-weight: 700; }
        .sidebar .logout { margin-top: auto; padding: 0 24px; }
        .sidebar .logout button { width: 100%; background: #ef4444; color: white; border: none; padding: 10px; border-radius: 8px; font-weight: 700; cursor: pointer; }
        .main { margin-left: 240px; flex: 1; display: flex; flex-direction: column; min-width: 0; width: calc(100% - 240px); }
        .topbar { background: white; padding: 16px 28px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 10; }
        .topbar h2 { font-size: 19px; margin: 0; color: #1e293b; }
        .topbar .user { display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600; }
        .topbar .avatar { width: 36px; height: 36px; background: #4f46e5; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; }
        .content { padding: 20px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo">My<span>Blog</span></div>
        <div class="section-label">MENU</div>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">📊 <span>Dashboard</span></a>
        <a href="{{ route('posts.index') }}" class="{{ request()->routeIs('posts.*') ? 'active' : '' }}">📝 <span>All Posts</span></a>
        <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">👥 <span>Users</span></a>
        <div class="section-label">ACCOUNT</div>
        <a href="#">👤 <span>Profile</span></a>
        <a href="#">⚙️ <span>Settings</span></a>
        <div class="logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">🚪 Log Out</button>
            </form>
        </div>
    </div>

    <div class="main">
        <div class="topbar">
            <h2>Welcome to MyBlog 👋</h2>
            <div class="user">
                <span>Hi, {{ auth()->user()->name ?? 'User' }}</span>
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</div>
            </div>
        </div>

        <div class="content">
            @yield('content')
        </div>
    </div>

</body>
</html>