<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel')</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: system-ui, sans-serif;
            background: #F8FAFC;
            margin: 0;
            color: #0F172A;
        }

        .topbar {
            background: #0F172A;
            color: #fff;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar .left {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .topbar .brand {
            font-weight: 600;
        }

        .topbar nav {
            display: flex;
            gap: 16px;
            font-size: 14px;
        }

        .topbar nav a {
            color: #9ca3af;
            text-decoration: none;
        }

        .topbar nav a.active,
        .topbar nav a:hover {
            color: #fff;
        }

        .topbar nav a.active {
            border-bottom: 2px solid #D4A017;
            padding-bottom: 2px;
        }

        .topbar .user {
            display: flex;
            align-items: center;
            gap: 16px;
            font-size: 14px;
        }

        .topbar button {
            background: transparent;
            color: #fff;
            border: 1px solid #4b5563;
            border-radius: 6px;
            padding: 6px 12px;
            cursor: pointer;
        }

        .content {
            max-width: 1100px;
            margin: 24px auto;
            padding: 0 24px;
        }

        .card {
            background: #fff;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
        }

        h1 {
            margin: 0 0 16px;
            font-size: 22px;
        }
    </style>
</head>

<body>
    <header class="topbar">
        <div class="left">
            <div class="brand">@yield('panel_name', 'Panel')</div>

            @if (auth()->user()->isSuperAdmin())
                <nav>
                    <a href="{{ route('admin.dashboard') }}"
                        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Ana Sayfa</a>
                    @php($bekleyen = \App\Models\User::where('role', \App\Models\User::ROLE_DEVELOPER)->where('status', \App\Models\User::STATUS_PENDING)->count())
                    <a href="{{ route('admin.applications') }}"
                        class="{{ request()->routeIs('admin.applications*') ? 'active' : '' }}">Başvurular @if ($bekleyen > 0)
                            <span
                                style="background: #D4A017; color: #0F172A; border-radius: 999px; padding: 1px 7px; font-size: 12px; font-weight: 600; margin-left: 4px;">{{ $bekleyen }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.developers') }}"
                        class="{{ request()->routeIs('admin.developers') ? 'active' : '' }}">Geliştiriciler</a>
                    <a href="{{ route('admin.super-admins') }}"
                        class="{{ request()->routeIs('admin.super-admins*') ? 'active' : '' }}">Süper Adminler</a>
                </nav>
            @endif
        </div>

        <div class="user">
            <span>{{ auth()->user()->name }}</span>
            <form method="POST" action="/cikis">
                @csrf
                <button type="submit">Çıkış</button>
            </form>
        </div>
    </header>

    <main class="content">
        @yield('content')
    </main>
</body>

</html>
