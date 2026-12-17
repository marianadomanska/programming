@extends('layouts.app')

@section('title', 'Редагування користувача')

@section('content')
<div style="background:rgba(255,255,255,0.92);padding:30px;border-radius:12px;max-width:650px;margin:auto;">

    <h1>Редагування користувача</h1>

    <p>{{ $user->name }}</p>

    @if ($errors->any())
        <div style="color:darkred;margin-bottom:20px;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')

        <div style="margin-bottom:20px;">
            <label for="name">Ім'я</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name', $user->name) }}"
                   required
                   style="display:block;width:100%;padding:10px;margin-top:8px;box-sizing:border-box;">
        </div>

        <div style="margin-bottom:20px;">
            <label for="email">Електронна пошта</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email', $user->email) }}"
                   required
                   style="display:block;width:100%;padding:10px;margin-top:8px;box-sizing:border-box;">
        </div>

        <div style="margin-bottom:25px;">
            <h3>Ролі користувача</h3>

            @foreach ($roles as $role)
                <label style="display:block;margin:12px 0;">
                    <input type="checkbox"
                           name="roles[]"
                           value="{{ $role }}"
                           @checked(in_array($role, old('roles', $user->getRoleNames()->all())))>
                    {{ $role }}
                </label>
            @endforeach
        </div>

        <button type="submit"
                style="background:#FFD1DC;border:1px solid #e7b9c5;padding:12px 25px;border-radius:8px;cursor:pointer;">
            Зберегти зміни
        </button>

        <a href="{{ route('users.index') }}" style="margin-left:20px;">
            Назад до списку
        </a>
    </form>
</div>
@endsection