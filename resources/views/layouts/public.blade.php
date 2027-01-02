<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kinora') | Kinora</title>
    <meta name="description" content="@yield('description', 'Kinora: yapay zekâ ile üretilen dizileri kendi uygulamanda yayınla.')">
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <style>
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: system-ui, sans-serif; background: #F8FAFC; color: #0F172A; margin: 0; min-height: 100vh; display: flex; flex-direction: column; line-height: 1.6; }
        a { color: #0F172A; }

        header { background: #0F172A; padding: 14px 24px; }
        header .inner { max-width: 960px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        header a { color: #fff; text-decoration: none; }
        header .brand { display: flex; align-items: center; gap: 10px; font-size: 22px; font-weight: 700; color: #D4A017; }
        header .brand img { width: 40px; height: 40px; border-radius: 9px; display: block; }
        header nav { display: flex; gap: 16px; font-size: 14px; }

        main { flex: 1; width: 100%; max-width: 960px; margin: 0 auto; padding: 24px; }
        .page { background: #fff; max-width: 760px; margin: 0 auto; padding: 32px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.08); overflow-wrap: break-word; }
        .page h1 { margin: 0 0 8px; font-size: 24px; }
        .page h2 { margin: 24px 0 8px; font-size: 17px; }
        .page .meta { color: #6b7280; font-size: 13px; margin: 0 0 24px; }
        .page hr { border: 0; border-top: 1px solid #e5e7eb; margin: 32px 0; }

        footer { background: #0F172A; color: #cbd5e1; padding: 24px; font-size: 13px; }
        footer .inner { max-width: 960px; margin: 0 auto; }
        footer nav { display: flex; flex-wrap: wrap; gap: 8px 20px; margin-bottom: 16px; }
        footer a { color: #fff; }
        footer p { margin: 4px 0; }

        @media (max-width: 600px) {
            header, footer { padding-left: 16px; padding-right: 16px; }
            main { padding: 12px; }
            .page { padding: 20px; }
        }
    </style>
    @yield('head')
</head>
<body>
    <header>
        <div class="inner">
            <a href="/" class="brand">
                <img src="/logo.png" alt="" width="40" height="40">
                Kinora
            </a>
            <nav>
                <a href="/giris">Giriş</a>
                <a href="/kayit">Geliştirici başvurusu</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="inner">
            <nav>
                <a href="/gizlilik-politikasi">Gizlilik / Privacy</a>
                <a href="/kullanim-kosullari">Koşullar / Terms</a>
                <a href="/iletisim">İletişim / Contact</a>
                <a href="/hesap-silme">Hesap silme / Delete account</a>
            </nav>
            <p>Humay Eğitim Yazılım Pazarlama İhracat ve İthalat Limited Şirketi</p>
            <p>Aşağı Eğlence Mahallesi, Karlıova Sokak No: 39 Daire: 8, Keçiören / Ankara</p>
            <p><a href="mailto:humaylm27@gmail.com">humaylm27@gmail.com</a></p>
        </div>
    </footer>
</body>
</html>
