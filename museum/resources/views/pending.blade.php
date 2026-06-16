@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2>Модерация ветеранов</h2>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-secondary mb-3">← Назад в админ-панель</a>
            <hr>
        </div>
    </div>

    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link active" href="{{ route('admin.veterans.pending') }}">На модерации</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.veterans.approved') }}">Одобренные</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.veterans.rejected') }}">Отклонённые</a>
        </li>
    </ul>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Фото</th>
                    <th>ФИО</th>
                    <th>Звание</th>
                    <th>Добавил</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($veterans as $veteran)
                <tr>
                    <td>{{ $veteran->id }}</td>
                    <td style="width: 80px;">
                        @if($veteran->photo_url)
                            <img src="{{ $veteran->photo_url }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                        @else
                            <i class="fas fa-user-circle fa-2x text-muted"></i>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $veteran->last_name }} {{ $veteran->first_name }} {{ $veteran->patronymic }}</strong>
                    </td>
                    <td>{{ $veteran->rank ?? '-' }}</td>
                    <td>{{ $veteran->user->name ?? 'Неизвестно' }}</td>
                    <td>{{ $veteran->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <form action="{{ route('admin.veterans.approve', $veteran->id) }}" method="POST" style="display:inline-block">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success" title="Одобрить">
                                <i class="fas fa-check"></i> Одобрить
                            </button>
                        </form>
                        <form action="{{ route('admin.veterans.reject', $veteran->id) }}" method="POST" style="display:inline-block">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger" title="Отклонить">
                                <i class="fas fa-times"></i> Отклонить
                            </button>
                        </form>
                        <a href="{{ route('veteran.show', $veteran->id) }}" class="btn btn-sm btn-info" target="_blank">
                            <i class="fas fa-eye"></i> Просмотр
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4">Нет заявок на модерацию</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $veterans->links() }}
</div>
@endsection