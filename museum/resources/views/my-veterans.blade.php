@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Мои ветераны</h2>
        <a href="{{ route('veteran.create') }}" class="btn btn-gold">
            <i class="fas fa-plus me-2"></i>Добавить ветерана
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($veterans->isEmpty())
        <div class="alert alert-info text-center py-4">
            <i class="fas fa-users fa-3x mb-3 d-block text-muted"></i>
            <p>Вы ещё не добавляли ветеранов.</p>
            <a href="{{ route('veteran.create') }}" class="btn btn-gold mt-2">Добавить ветерана</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ФИО</th>
                        <th>Звание</th>
                        <th>Статус</th>
                        <th>Дата добавления</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($veterans as $veteran)
                    <tr>
                        <td>
                            <strong>{{ $veteran->last_name }} {{ $veteran->first_name }}</strong>
                            @if($veteran->patronymic)
                                <br><small class="text-muted">{{ $veteran->patronymic }}</small>
                            @endif
                        </td>
                        <td>{{ $veteran->rank ?? '-' }}</td>
                        <td>
                            @if($veteran->status == 'pending')
                                <span class="badge bg-warning">На модерации</span>
                            @elseif($veteran->status == 'approved')
                                <span class="badge bg-success">Одобрен</span>
                            @else
                                <span class="badge bg-danger">Отклонён</span>
                            @endif
                        </td>
                        <td>{{ $veteran->created_at->format('d.m.Y H:i') }}</td>
                        <td>
                            @if($veteran->status == 'pending')
                                <a href="{{ route('veteran.edit', $veteran->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit me-1"></i>Редактировать
                                </a>
                            @else
                                <button class="btn btn-sm btn-secondary" disabled>
                                    <i class="fas fa-edit me-1"></i>Редактировать
                                </button>
                                <small class="d-block text-muted mt-1">(недоступно)</small>
                            @endif
                        </td
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $veterans->links() }}
        </div>
    @endif
</div>
@endsection