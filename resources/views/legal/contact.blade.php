@extends('layouts.public')

@section('title', 'İletişim / Contact')

@section('content')
<div class="page">
    <h1>İletişim</h1>
    <p class="meta"><a href="#english">English</a></p>

    <p><strong>Humay Eğitim Yazılım Pazarlama İhracat ve İthalat Limited Şirketi</strong></p>
    <p>Aşağı Eğlence Mahallesi, Karlıova Sokak No: 39 Daire: 8, Keçiören / Ankara</p>
    <p>E-posta: <a href="mailto:humaylm27@gmail.com">humaylm27@gmail.com</a></p>

    <h2>Hangi konularda yazabilirsiniz?</h2>
    <ul>
        <li>Uygulama ve hesap desteği</li>
        <li>Gizlilik ve KVKK başvuruları</li>
        <li>Geliştirici başvurusu ve bölüm hakları</li>
    </ul>
    <p>Hesabınızı silmek için <a href="/hesap-silme">hesap silme sayfasına</a> bakın.</p>

    <hr>

    <div lang="en" id="english">
        <h1>Contact</h1>

        <p><strong>Humay Eğitim Yazılım Pazarlama İhracat ve İthalat Limited Şirketi</strong></p>
        <p>Aşağı Eğlence Mahallesi, Karlıova Sokak No: 39 Daire: 8, Keçiören / Ankara, Türkiye</p>
        <p>Email: <a href="mailto:humaylm27@gmail.com">humaylm27@gmail.com</a></p>

        <h2>What can you write to us about?</h2>
        <ul>
            <li>App and account support</li>
            <li>Privacy and data protection requests</li>
            <li>Developer applications and episode credits</li>
        </ul>
        <p>To delete your account, see the <a href="/hesap-silme">account deletion page</a>.</p>
    </div>
</div>
@endsection
