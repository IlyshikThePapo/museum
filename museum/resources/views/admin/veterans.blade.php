@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2>Модерация ветеранов</h2>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ФИО</th>
                    <th>Звание</th>
                    <th>Добавил</th>
                    <th>Дата добавления</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($veterans as $veteran)
                <tr>
                    <td>{{ $veteran->last_name }} {{ $veteran->first_name }} {{ $veteran->patronymic }}</td>
                    <td>{{ $veteran->rank ?? '-' }}</td>
                    <td>{{ $veteran->user->name ?? 'Неизвестно' }}</td>
                    <td>{{ $veteran->created_at ? $veteran->created_at->format('d.m.Y H:i') : 'Дата не указана' }}</td>
                    <td>
                        @if($veteran->status == 'pending')
                            <span class="badge bg-warning">На модерации</span>
                        @elseif($veteran->status == 'approved')
                            <span class="badge bg-success">Одобрен</span>
                        @else
                            <span class="badge bg-danger">Отклонён</span>
                        @endif
                    </td>
                    <td>
                        @if($veteran->status == 'pending')
                        <form action="{{ route('admin.veterans.approve', $veteran->id) }}" method="POST" style="display:inline-block">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">✅ Одобрить</button>
                        </form>
                        <form action="{{ route('admin.veterans.reject', $veteran->id) }}" method="POST" style="display:inline-block">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger">❌ Отклонить</button>
                        </form>
                        @endif
                        <a href="{{ route('admin.veterans.edit', $veteran->id) }}" class="btn btn-sm btn-warning">✏ Редактировать</a>
                        <form action="{{ route('admin.veterans.destroy', $veteran->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Удалить ветерана?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-dark">🗑 Удалить</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    {{ $veterans->links() }}
</div>
@endsection