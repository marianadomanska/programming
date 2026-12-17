@extends('layouts.app')

@section('title', 'Кабінет адміністратора')

@section('content')
<div style="background:rgba(255,255,255,0.92);padding:30px;border-radius:12px;">
    <h1>Кабінет адміністратора</h1>
    <p>Вітаємо, {{ auth()->user()->name }}!</p>
    <p>Статистика салону краси:</p>

    <div style="display:flex;gap:20px;flex-wrap:wrap;margin:25px 0;">
        <div style="background:#FFD1DC;padding:25px;border-radius:10px;">
            <h2>{{ $postsCount }}</h2>
            <p>Публікацій блогу</p>
        </div>

        <div style="background:#FFD1DC;padding:25px;border-radius:10px;">
            <h2>{{ $authorsCount }}</h2>
            <p>Авторів</p>
        </div>

        <div style="background:#FFD1DC;padding:25px;border-radius:10px;">
            <h2>{{ $usersCount }}</h2>
            <p>Усього користувачів</p>
        </div>
    </div>

    <p>
        <a href="{{ route('blog.admin') }}">Керування блогом</a>
    </p>

    <p>
        <a href="{{ route('users.index') }}">Керування користувачами</a>
    </p>
</div>
@endsection