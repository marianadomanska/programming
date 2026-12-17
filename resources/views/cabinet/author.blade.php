@extends('layouts.app')

@section('title', 'Кабінет автора')

@section('content')
<div style="background:rgba(255,255,255,0.92);padding:30px;border-radius:12px;">
    <h1>Кабінет автора</h1>
    <p>Вітаємо, {{ auth()->user()->name }}!</p>
    <p>Тут відображаються ваші публікації блогу.</p>

    @can('create', \App\Models\Blog::class)
        <p>
            <a href="{{ route('blog.create') }}">Створити публікацію</a>
        </p>
    @endcan

    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#FFD1DC;">
                <th style="padding:12px;border:1px solid #e7b9c5;">Назва</th>
                <th style="padding:12px;border:1px solid #e7b9c5;">Дата</th>
                <th style="padding:12px;border:1px solid #e7b9c5;">Дії</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($posts as $post)
                <tr>
                    <td style="padding:12px;border:1px solid #e7b9c5;">
                        {{ $post->title }}
                    </td>

                    <td style="padding:12px;border:1px solid #e7b9c5;">
                        {{ $post->dt_created }}
                    </td>

                    <td style="padding:12px;border:1px solid #e7b9c5;">
                        <a href="{{ route('blog.show', $post) }}">Переглянути</a>

                        @can('update', $post)
                            |
                            <a href="{{ route('blog.edit', $post) }}">Редагувати</a>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="padding:15px;text-align:center;">
                        У вас поки немає публікацій.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:20px;">
        {{ $posts->links() }}
    </div>
</div>
@endsection