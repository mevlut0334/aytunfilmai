<?php

return [
    'required' => ':attribute alanı zorunludur.',
    'string' => ':attribute alanı metin olmalıdır.',
    'email' => ':attribute alanına geçerli bir e-posta adresi girin.',
    'unique' => 'Bu :attribute zaten kayıtlı.',
    'confirmed' => ':attribute tekrarı eşleşmiyor.',
    'accepted' => ':attribute kabul edilmelidir.',
    'in' => 'Seçilen :attribute geçersiz.',

    'max' => [
        'numeric' => ':attribute en fazla :max olabilir.',
        'file' => ':attribute en fazla :max kilobayt olabilir.',
        'string' => ':attribute en fazla :max karakter olabilir.',
        'array' => ':attribute en fazla :max öğe içerebilir.',
    ],

    'min' => [
        'numeric' => ':attribute en az :min olmalıdır.',
        'file' => ':attribute en az :min kilobayt olmalıdır.',
        'string' => ':attribute en az :min karakter olmalıdır.',
        'array' => ':attribute en az :min öğe içermelidir.',
    ],

    'attributes' => [
        'name' => 'Ad Soyad',
        'email' => 'E-posta',
        'password' => 'Şifre',
        'phone' => 'Telefon',
        'country_code' => 'Ülke kodu',
        'terms' => 'Kullanım Koşulları ve Gizlilik Politikası',
    ],
];
