<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Geliştirici Kaydı</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; background: #F8FAFC; margin: 0; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 24px 0; }
        .card { background: #fff; padding: 32px; border-radius: 8px; width: 100%; max-width: 380px; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        h1 { margin: 0 0 24px; font-size: 22px; }
        label { display: block; margin-bottom: 4px; font-size: 14px; }
        input, select { width: 100%; padding: 10px; margin-bottom: 16px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 15px; background: #fff; }
        button { width: 100%; padding: 10px; background: #D4A017; color: #0F172A; font-weight: 500; border: 0; border-radius: 6px; font-size: 15px; cursor: pointer; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .error ul { margin: 0; padding-left: 18px; }
        .note { font-size: 13px; color: #6b7280; margin: 0 0 16px; }
        .hint { font-size: 12px; color: #6b7280; margin: -10px 0 16px; }
        .phone-row { display: flex; gap: 8px; }
        .phone-row select { width: 45%; }
        .phone-row input { width: 55%; }
        .check { display: flex; align-items: flex-start; gap: 8px; font-size: 13px; margin-bottom: 16px; }
        .check input { width: auto; margin: 2px 0 0; }
        .check a { color: #0F172A; }
        .link { text-align: center; margin-top: 16px; font-size: 14px; }
        .link a { color: #0F172A; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Geliştirici Kaydı</h1>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <p class="note">Başvurunuz yönetici onayından sonra aktif olur. Onaylanana kadar giriş yapamazsınız.</p>

        <form method="POST" action="/kayit">
            @csrf
            <label for="name">Ad Soyad</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>

            <label for="email">E-posta</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>

            <label for="phone">Telefon</label>
            <div class="phone-row">
                <select name="country_code" aria-label="Ülke kodu">
                    @foreach ($countryCodes as $code => $label)
                        <option value="{{ $code }}" @selected(old('country_code', '+90') === $code)>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="555 123 45 67" required>
            </div>
            <p class="hint">Telefon numaranız doğrulanacaktır.</p>

            <label for="password">Şifre</label>
            <input type="password" id="password" name="password" required>

            <label for="password_confirmation">Şifre (tekrar)</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>

            <label class="check">
                <input type="checkbox" name="terms" value="1" @checked(old('terms')) required>
                <span>
                    <a href="/kullanim-kosullari" target="_blank">Kullanım Koşulları</a> ve
                    <a href="/gizlilik-politikasi" target="_blank">Gizlilik Politikası</a>'nı kabul ediyorum.
                </span>
            </label>

            <button type="submit">Başvur</button>
        </form>

        <div class="link">Zaten hesabın var mı? <a href="/giris">Giriş yap</a></div>
    </div>
</body>
</html>
