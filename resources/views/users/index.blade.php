@extends('layouts.app')

@section('title', 'Керування користувачами')

@section('content')
<div style="background:rgba(255,255,255,0.92);padding:30px;border-radius:12px;">

    <h1>Керування користувачами</h1>
    <p>Список користувачів салону краси та їхні ролі.</p>

    @if (session('status'))
        <p style="color:green;">{{ session('status') }}</p>
    @endif

    <div style="overflow-x:auto;margin-top:20px;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#FFD1DC;">
                    <th style="padding:12px;border:1px solid #e7b9c5;">№</th>
                    <th style="padding:12px;border:1px solid #e7b9c5;">Ім'я</th>
                    <th style="padding:12px;border:1px solid #e7b9c5;">Email</th>
                    <th style="padding:12px;border:1px solid #e7b9c5;">Роль</th>
                    <th style="padding:12px;border:1px solid #e7b9c5;">Дата</th>
                    <th style="padding:12px;border:1px solid #e7b9c5;">Дії</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $i => $user)
                    <tr>
                        <td style="padding:12px;border:1px solid #e7b9c5;">
                            {{ $users->firstItem() + $i }}
                        </td>

                        <td style="padding:12px;border:1px solid #e7b9c5;">
                            {{ $user->name }}
                        </td>

                        <td style="padding:12px;border:1px solid #e7b9c5;">
                            {{ $user->email }}
                        </td>

                        <td style="padding:12px;border:1px solid #e7b9c5;">
                            {{ $user->roles->pluck('name')->implode(', ') ?: 'Без ролі' }}
                        </td>

                        <td style="padding:12px;border:1px solid #e7b9c5;">
                            {{ $user->created_at->format('d.m.Y') }}
                        </td>

                        <td style="padding:12px;border:1px solid #e7b9c5;">
                            @can('update', $user)
                                <a href="{{ route('users.edit', $user) }}">
                                    Редагувати
                                </a>
                            @endcan

                            @can('delete', $user)
                                <form method="POST"
                                      action="{{ route('users.destroy', $user) }}"
                                      style="display:inline;"
                                      onsubmit="return confirm('Видалити цього користувача?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            style="background:#FFD1DC;border:1px solid #e7b9c5;padding:8px;border-radius:6px;cursor:pointer;">
                                        Видалити
                                    </button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:20px;text-align:center;">
                            Користувачів немає.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $users->links() }}
    </div>
</div>
@endsection