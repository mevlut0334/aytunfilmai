<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giriş</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; background: #F8FAFC; margin: 0; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card { background: #fff; padding: 32px; border-radius: 8px; width: 100%; max-width: 380px; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        h1 { margin: 0 0 24px; font-size: 22px; }
        label { display: block; margin-bottom: 4px; font-size: 14px; }
        input { width: 100%; padding: 10px; margin-bottom: 16px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 15px; }
        button { width: 100%; padding: 10px; background: #D4A017; color: #0F172A; font-weight: 500; border: 0; border-radius: 6px; font-size: 15px; cursor: pointer; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .link { text-align: center; margin-top: 16px; font-size: 14px; }
        .link a { color: #0F172A; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Giriş</h1>

        @if (session('status'))
            <div class="success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="/giris">
            @csrf
            <label for="email">E-posta</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Şifre</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Giriş yap</button>
        </form>

        <div class="link">Hesabın yok mu? <a href="/kayit">Geliştirici olarak başvur</a></div>
    </div>
</body>
</html>
