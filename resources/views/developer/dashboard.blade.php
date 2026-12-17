@extends('layouts.panel')

@section('title', 'Geliştirici Paneli')
@section('panel_name', 'Geliştirici Paneli')

@section('content')
    <div class="card">
        <h1>Hoş geldin, {{ auth()->user()->name }}</h1>
        <p>Geliştirici paneli hazır. Uygulamalarını yönetebileceğin sayfalar sonraki adımlarda eklenecek.</p>
    </div>
@endsection
