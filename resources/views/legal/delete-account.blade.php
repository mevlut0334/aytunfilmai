@extends('layouts.public')

@section('title', 'Hesap Silme / Delete Account')

@section('content')
<div class="page">
    <h1>Kinora Hesap Silme</h1>
    <p class="meta"><a href="#english">English</a></p>

    <p>Kinora, <strong>Humay Eğitim Yazılım Pazarlama İhracat ve İthalat Limited Şirketi</strong> tarafından sunulur. Hesabınızı ve hesabınıza bağlı verileri aşağıdaki yollarla sildirebilirsiniz.</p>

    <h2>1. Uygulama içinden</h2>
    <ol>
        <li>Kinora uygulamasını açın.</li>
        <li>Ana sayfanın sağ üstündeki kişi simgesine dokunun.</li>
        <li>"Hesabı sil" düğmesine dokunun ve onaylayın.</li>
    </ol>
    <p>Hesap hemen silinir.</p>

    <h2>2. Uygulama yüklü değilse</h2>
    <p>Hesabınızda kayıtlı e-posta adresinden <a href="mailto:humaylm27@gmail.com?subject=Hesap%20silme%20talebi">humaylm27@gmail.com</a> adresine "Hesap silme talebi" konulu bir e-posta gönderin ve uygulama adını (Kinora) yazın. Talebiniz en geç 30 gün içinde yerine getirilir.</p>

    <h2>Silinen veriler</h2>
    <p>E-posta adresiniz, şifreniz, cihaz kimliğiniz, dil tercihiniz, puan hareketleriniz, açtığınız bölümler, "Listem" ve abonelik kayıtlarınız silinir. Yasal olarak saklanması gereken kayıtlar ve teknik bağlantı kayıtları, gerekli süre boyunca saklanabilir.</p>

    <h2>Aboneliğiniz varsa</h2>
    <p>Hesabı silmek mağazadaki aboneliğinizi <strong>iptal etmez</strong>. Aboneliği Google Play ya da App Store üzerinden ayrıca iptal edin.</p>

    <h2>Geliştirici hesapları</h2>
    <p>Web sitesindeki geliştirici hesabınızın silinmesini, kayıtlı e-posta adresinizden aynı adrese yazarak isteyebilirsiniz.</p>

    <hr>

    <div lang="en" id="english">
        <h1>Delete your Kinora account</h1>

        <p>Kinora is provided by <strong>Humay Eğitim Yazılım Pazarlama İhracat ve İthalat Limited Şirketi</strong>. You can have your account and its data deleted in the following ways.</p>

        <h2>1. In the app</h2>
        <ol>
            <li>Open the Kinora app.</li>
            <li>Tap the person icon at the top right of the home screen.</li>
            <li>Tap "Delete account" and confirm.</li>
        </ol>
        <p>The account is deleted immediately.</p>

        <h2>2. If you no longer have the app</h2>
        <p>Send an email with the subject "Account deletion request" from your registered email address to <a href="mailto:humaylm27@gmail.com?subject=Account%20deletion%20request">humaylm27@gmail.com</a> and mention the app name (Kinora). Your request is completed within 30 days.</p>

        <h2>Data that is deleted</h2>
        <p>Your email address, password, device identifier, language preference, point history, unlocked episodes, "My List" and subscription records are deleted. Records we are legally required to keep and technical connection logs may be retained for as long as necessary.</p>

        <h2>If you have a subscription</h2>
        <p>Deleting your account does <strong>not cancel</strong> a store subscription. Cancel it separately in Google Play or the App Store.</p>

        <h2>Developer accounts</h2>
        <p>To delete a developer account on the website, write to the same address from your registered email.</p>
    </div>
</div>
@endsection
