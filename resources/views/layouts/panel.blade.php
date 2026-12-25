<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel')</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; background: #F8FAFC; margin: 0; color: #0F172A; }
        .topbar { background: #0F172A; color: #fff; padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; }
        .topbar .left { display: flex; align-items: center; gap: 24px; }
        .topbar .brand { font-weight: 600; }
        .topbar nav { display: flex; gap: 16px; font-size: 14px; }
        .topbar nav a { color: #9ca3af; text-decoration: none; }
        .topbar nav a.active, .topbar nav a:hover { color: #fff; }
        .topbar nav a.active { border-bottom: 2px solid #D4A017; padding-bottom: 2px; }
        .topbar .user { display: flex; align-items: center; gap: 16px; font-size: 14px; }
        .topbar button { background: transparent; color: #fff; border: 1px solid #4b5563; border-radius: 6px; padding: 6px 12px; cursor: pointer; }
        .badge { background: #D4A017; color: #0F172A; border-radius: 999px; padding: 1px 7px; font-size: 12px; font-weight: 600; margin-left: 4px; }
        .content { max-width: 1100px; margin: 24px auto; padding: 0 24px; }
        .card { background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, .08); overflow-x: auto; }
        h1 { margin: 0 0 16px; font-size: 22px; }

        @media (max-width: 768px) {
            .topbar { flex-direction: column; align-items: stretch; gap: 12px; padding: 12px 16px; }
            .topbar .left { flex-direction: column; align-items: flex-start; gap: 12px; }
            .topbar nav { flex-wrap: wrap; gap: 10px 16px; }
            .topbar .user { justify-content: space-between; }
            .content { margin: 16px auto; padding: 0 12px; }
            .card { padding: 16px; }
            h1 { font-size: 19px; }
            table { min-width: 600px; }
            input, select, textarea { font-size: 16px !important; }
        }
    </style>
</head>

<body>
    <header class="topbar">
        <div class="left">
            <div class="brand">@yield('panel_name', 'Panel')</div>

            @if (auth()->user()->isSuperAdmin())
                @php
                    $bekleyen = \App\Models\User::where('role', \App\Models\User::ROLE_DEVELOPER)
                        ->where('status', \App\Models\User::STATUS_PENDING)
                        ->count();

                    // İşlenen talepler ve revizyon bekleyen bölümü olan talepler.
                    $islenen = \App\Models\ContentRequest::where('status', \App\Models\ContentRequest::STATUS_PROCESSING)
                        ->orWhereHas('episodes', fn ($query) => $query->where('approval_status', \App\Models\Episode::APPROVAL_REVISION))
                        ->count();

                    // Onaylanmış, yayın bekleyen bölümler.
                    $onaylanan = \App\Models\Episode::where('approval_status', \App\Models\Episode::APPROVAL_APPROVED)
                        ->where('is_published', false)
                        ->count();
                @endphp

                <nav>
                    <a href="{{ route('admin.dashboard') }}"
                        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Ana Sayfa</a>
                    <a href="{{ route('admin.applications') }}"
                        class="{{ request()->routeIs('admin.applications*') ? 'active' : '' }}">Başvurular @if ($bekleyen > 0)
                            <span class="badge">{{ $bekleyen }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.requests.index') }}"
                        class="{{ request()->routeIs('admin.requests*') ? 'active' : '' }}">Talepler @if ($islenen > 0)
                            <span class="badge">{{ $islenen }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.approved.index') }}"
                        class="{{ request()->routeIs('admin.approved*') ? 'active' : '' }}">Onaylananlar @if ($onaylanan > 0)
                            <span class="badge">{{ $onaylanan }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.autonomous.index') }}"
                        class="{{ request()->routeIs('admin.autonomous*') ? 'active' : '' }}">Otonom</a>
                    <a href="{{ route('admin.developers') }}"
                        class="{{ request()->routeIs('admin.developers', 'admin.credits*') ? 'active' : '' }}">Geliştiriciler</a>
                    <a href="{{ route('admin.apps.index') }}"
                        class="{{ request()->routeIs('admin.apps*') ? 'active' : '' }}">Uygulamalar</a>
                    <a href="{{ route('admin.series.index') }}"
                        class="{{ request()->routeIs('admin.series*', 'admin.seasons*', 'admin.episodes*') ? 'active' : '' }}">Diziler</a>
                    <a href="{{ route('admin.categories.index') }}"
                        class="{{ request()->routeIs('admin.categories*') ? 'active' : '' }}">Kategoriler</a>
                    <a href="{{ route('admin.languages.index') }}"
                        class="{{ request()->routeIs('admin.languages*') ? 'active' : '' }}">Diller</a>
                    <a href="{{ route('admin.ui-translations.index') }}"
                        class="{{ request()->routeIs('admin.ui-translations*') ? 'active' : '' }}">Metinler</a>
                    <a href="{{ route('admin.settings.edit') }}"
                        class="{{ request()->routeIs('admin.settings*') ? 'active' : '' }}">Ayarlar</a>
                    <a href="{{ route('admin.super-admins') }}"
                        class="{{ request()->routeIs('admin.super-admins*') ? 'active' : '' }}">Süper Adminler</a>
                </nav>
            @elseif (auth()->user()->isDeveloper())
                <nav>
                    <a href="{{ route('developer.dashboard') }}"
                        class="{{ request()->routeIs('developer.dashboard') ? 'active' : '' }}">Ana Sayfa</a>
                    <a href="{{ route('developer.apps') }}"
                        class="{{ request()->routeIs('developer.apps') ? 'active' : '' }}">Uygulamalarım</a>
                    <a href="{{ route('developer.requests.index') }}"
                        class="{{ request()->routeIs('developer.requests*') ? 'active' : '' }}">Taleplerim</a>
                    <a href="{{ route('developer.credits') }}"
                        class="{{ request()->routeIs('developer.credits') ? 'active' : '' }}">Bakiye</a>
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
