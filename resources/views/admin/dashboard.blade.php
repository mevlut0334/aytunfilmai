@extends('layouts.panel')

@section('title', 'Süper Admin Paneli')
@section('panel_name', 'Süper Admin Paneli')

@section('content')
    <div class="card">
        <h1>Hoş geldin, {{ auth()->user()->name }}</h1>
        <p>Süper admin paneli hazır. Menü ve yönetim sayfaları sonraki adımlarda eklenecek.</p>
    </div>
@endsection
