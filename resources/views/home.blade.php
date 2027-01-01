@extends('layouts.public')

@section('title', 'Kendi Dizi Uygulamanı Yayınla')

@section('description', 'Kendi dizi uygulamanı ücretsiz yayınla, ortalama 3 haftada gelir elde etmeye başla. Şirket kurma zorunluluğu yok.')

@section('head')
    <link rel="canonical" href="https://kinorafilmai.com/">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="tr_TR">
    <meta property="og:site_name" content="Kinora">
    <meta property="og:title" content="Kendi Dizi Uygulamanı Yayınla | Kinora">
    <meta property="og:description" content="Kendi dizi uygulamanı ücretsiz yayınla, ortalama 3 haftada gelir elde etmeye başla.">
    <meta property="og:url" content="https://kinorafilmai.com/">
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Organization",
        "name": "Kinora",
        "legalName": "Humay Eğitim Yazılım Pazarlama İhracat ve İthalat Limited Şirketi",
        "url": "https://kinorafilmai.com/",
        "email": "humaylm27@gmail.com"
    }
    </script>
    <style>
        main { max-width: 1280px; }
        header .inner, footer .inner { max-width: 1232px; }

        .hero { display: grid; grid-template-columns: 1.4fr 1fr; gap: 24px; align-items: center; padding: 48px 40px; border-radius: 24px; color: #fff; background: radial-gradient(circle at 85% 10%, rgba(212,160,23,.45), transparent 45%), radial-gradient(circle at 0% 100%, rgba(99,102,241,.35), transparent 50%), #0F172A; }
        .hero h1 { font-size: 44px; line-height: 1.15; margin: 0 0 16px; }
        .hero h1 span { color: #D4A017; }
        .hero p { color: #cbd5e1; font-size: 17px; margin: 0 0 24px; }
        .button { display: inline-block; padding: 14px 28px; border-radius: 999px; background: #D4A017; color: #0F172A; font-weight: 700; text-decoration: none; margin: 0 8px 8px 0; transition: transform .2s, box-shadow .2s; }
        .button:hover { transform: translateY(-3px); box-shadow: 0 10px 24px rgba(212,160,23,.4); }
        .button.secondary { background: transparent; color: #fff; border: 1px solid #64748b; }

        .phone { width: 230px; margin: 0 auto; padding: 12px; border-radius: 36px; background: #020617; border: 3px solid #334155; box-shadow: 0 24px 60px rgba(0,0,0,.5); transform: rotate(4deg); overflow: hidden; }
        .screen-title { color: #D4A017; font-weight: 700; margin: 4px 4px 10px; }
        .banner { height: 110px; border-radius: 14px; margin-bottom: 12px; background: linear-gradient(135deg, #7c3aed, #db2777, #f59e0b); display: flex; align-items: center; justify-content: center; font-size: 34px; }
        .row { overflow: hidden; margin-bottom: 10px; }
        .track { display: flex; width: max-content; animation: slide 14s linear infinite; }
        .track.reverse { animation-direction: reverse; }
        .poster { width: 62px; height: 90px; border-radius: 8px; margin-right: 8px; }
        .p1 { background: linear-gradient(160deg, #0ea5e9, #1e3a8a); }
        .p2 { background: linear-gradient(160deg, #f97316, #7f1d1d); }
        .p3 { background: linear-gradient(160deg, #10b981, #064e3b); }
        .p4 { background: linear-gradient(160deg, #a855f7, #312e81); }
        @keyframes slide { to { transform: translateX(-50%); } }

        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin: -24px 24px 0; position: relative; }
        .stat { background: #fff; border-radius: 16px; padding: 20px; text-align: center; box-shadow: 0 10px 30px rgba(15,23,42,.12); }
        .stat strong { display: block; font-size: 30px; color: #B8860B; }

        .tax { margin-top: 40px; padding: 32px; border-radius: 20px; text-align: center; background: linear-gradient(120deg, #D4A017, #F5D060); }
        .tax h2 { margin: 0; font-size: 26px; }
        .tax p { margin: 8px 0 0; font-size: 20px; font-weight: 600; }

        .block { margin-top: 48px; }
        .block h2 { font-size: 28px; margin: 0 0 20px; text-align: center; }
        .steps { list-style: none; padding: 0; margin: 0 auto; max-width: 640px; counter-reset: step; }
        .steps li { counter-increment: step; position: relative; padding: 0 0 28px 68px; }
        .steps li::before { content: counter(step); position: absolute; left: 0; top: 0; width: 44px; height: 44px; border-radius: 50%; background: #0F172A; color: #D4A017; font-weight: 700; display: flex; align-items: center; justify-content: center; }
        .steps li:not(:last-child)::after { content: ""; position: absolute; left: 21px; top: 48px; bottom: 4px; width: 2px; background: #D4A017; }
        .steps h3 { margin: 0; font-size: 18px; }
        .steps p { margin: 4px 0 0; color: #475569; }

        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; }
        .box { background: #fff; padding: 24px; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,.08); transition: transform .2s, box-shadow .2s; }
        .box:hover { transform: translateY(-6px); box-shadow: 0 14px 30px rgba(15,23,42,.15); }
        .box .icon { font-size: 32px; }
        .box h3 { margin: 8px 0; font-size: 17px; }
        .box p { margin: 0; font-size: 14px; color: #475569; }

        details { background: #fff; padding: 16px 20px; border-radius: 12px; margin-bottom: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        summary { cursor: pointer; font-weight: 600; }
        .cta { margin-top: 48px; padding: 40px 20px; text-align: center; border-radius: 20px; background: #0F172A; color: #fff; }
        .cta h2 { margin: 0 0 20px; }
        .note { font-size: 12px; color: #64748b; text-align: center; margin-top: 16px; }

        @media (min-width: 900px) {
            .hero { padding: 72px 72px 88px; }
            .hero h1 { font-size: 60px; }
            .hero p { font-size: 20px; max-width: 600px; }
            .phone { width: 300px; }
            .banner { height: 145px; }
            .poster { width: 82px; height: 118px; }
            .stats { margin: -32px 48px 0; }
            .steps { max-width: none; display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; }
            .steps li { padding: 60px 0 0; text-align: center; }
            .steps li::before { left: calc(50% - 22px); }
            .steps li:not(:last-child)::after { left: calc(50% + 30px); top: 21px; bottom: auto; width: calc(100% - 36px); height: 2px; }
        }
        @media (max-width: 700px) {
            .hero { grid-template-columns: 1fr; padding: 32px 20px 48px; text-align: center; }
            .hero h1 { font-size: 32px; }
            .stats { grid-template-columns: 1fr; margin: 16px 0 0; }
        }
        @media (prefers-reduced-motion: reduce) {
            .track { animation: none; }
        }
    </style>
@endsection

@section('content')
<section class="hero">
    <div>
        <h1>Kendi <span>dizi uygulamanı</span> yayınla</h1>
        <p>Senaryonu gönder, dizini yapay zekâ ile üretelim. Netflix benzeri uygulaman kendi mağaza hesabında, kendi adınla yayınlansın.</p>
        <a class="button" href="/kayit">Geliştirici ol</a>
        <a class="button secondary" href="/giris">Giriş yap</a>
    </div>
    <div class="phone" aria-hidden="true">
        <div class="screen-title">Senin Uygulaman</div>
        <div class="banner">▶</div>
        <div class="row">
            <div class="track">
                @for ($i = 0; $i < 2; $i++)
                    <div class="poster p1"></div><div class="poster p2"></div><div class="poster p3"></div><div class="poster p4"></div>
                @endfor
            </div>
        </div>
        <div class="row">
            <div class="track reverse">
                @for ($i = 0; $i < 2; $i++)
                    <div class="poster p4"></div><div class="poster p3"></div><div class="poster p2"></div><div class="poster p1"></div>
                @endfor
            </div>
        </div>
    </div>
</section>

<div class="stats">
    <div class="stat"><strong>0 TL</strong>Uygulama hazırlama ücreti</div>
    <div class="stat"><strong>3 Hafta</strong>Ortalama gelire başlama süresi*</div>
    <div class="stat"><strong>2 Platform</strong>Android ve iOS</div>
</div>

<section class="tax">
    <h2>Devletten mobil geliştiriciye vergi avantajı</h2>
    <p>Şirket kurma zorunluluğu yok*</p>
</section>

<section class="block">
    <h2>Fikrinden yayına 4 adım</h2>
    <ol class="steps">
        <li><h3>Başvur</h3><p>Geliştirici kaydını oluştur, onaylanınca panelin açılsın.</p></li>
        <li><h3>Senaryonu gönder</h3><p>Konunu, karakterlerini ve ortam görsellerini ilet.</p></li>
        <li><h3>İzle ve onayla</h3><p>Bölümünü izle; onayla ya da revizyon iste.</p></li>
        <li><h3>Kazanmaya başla</h3><p>Dizin kendi uygulamanda izleyiciyle buluşsun.</p></li>
    </ol>
</section>

<section class="block">
    <h2>Sana neler sunuyoruz?</h2>
    <div class="grid">
        <div class="box"><div class="icon">📱</div><h3>Hazır uygulama</h3><p>Dizi, sezon ve bölüm yapısında Netflix benzeri deneyim.</p></div>
        <div class="box"><div class="icon">💰</div><h3>Gelir altyapısı</h3><p>Reklam ve abonelik geliri doğrudan senin hesabına gelir.</p></div>
        <div class="box"><div class="icon">🌍</div><h3>Çok dilli yayın</h3><p>Dizini farklı dillerde izleyiciye ulaştır.</p></div>
        <div class="box"><div class="icon">🎬</div><h3>Geliştirici paneli</h3><p>Talep, onay ve bölüm hakkını tek yerden yönet.</p></div>
    </div>
</section>

<section class="block">
    <h2>Sık sorulan sorular</h2>
    <details>
        <summary>Uygulama gerçekten ücretsiz mi?</summary>
        <p>Uygulamanın hazırlanması ve yayınlanması ücretsizdir. Bölüm üretimi ücretlidir; panelden bölüm hakkı satın alırsın.</p>
    </details>
    <details>
        <summary>Mağaza hesabı gerekiyor mu?</summary>
        <p>Evet. Google Play ve Apple geliştirici hesapları sana aittir, mağaza ücretlerini sen ödersin.</p>
    </details>
    <details>
        <summary>Kod yazmayı bilmem gerekiyor mu?</summary>
        <p>Hayır. Uygulamayı biz hazırlarız, sen hikâyene odaklanırsın.</p>
    </details>
</section>

<div class="cta">
    <h2>Hikâyen yayına hazır mı?</h2>
    <a class="button" href="/kayit">Hemen başvur</a>
</div>

<p class="note">* Vergi istisnası şartlarına bağlıdır. Süre tahminidir, kazanç garantisi değildir.</p>
@endsection
