@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Управление сражениями</h2>
        <a href="{{ route('admin.battles.create') }}" class="btn btn-gold">
            <i class="fas fa-plus me-2"></i>Добавить сражение
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Даты</th>
                    <th>Место</th>
                    <th>Координаты</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($battles as $battle)
                <tr>
                    <td>{{ $battle->id }}</td>
                    <td><strong>{{ $battle->name }}</strong></td>
                    <td>
                        @if($battle->start_date){{ $battle->start_date }}@endif
                        @if($battle->end_date) — {{ $battle->end_date }}@endif
                    </td>
                    <td>{{ $battle->location ?? '-' }}</td>
                    <td>
                        @if($battle->lat && $battle->lng)
                            {{ $battle->lat }}, {{ $battle->lng }}
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.battles.edit', $battle->id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.battles.destroy', $battle->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить сражение?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Сражений пока нет</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="admin-table">
        {{ $battles->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mt-3">← Назад в админ-панель</a>
</div>
@endsection