@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Управление экспонатами</h2>
        <a href="{{ route('admin.exhibits.create') }}" class="btn btn-gold">
            <i class="fas fa-plus me-2"></i>Добавить экспонат
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="admin-table">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Фото</th>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Год</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($exhibits as $exhibit)
                <tr>
                    <td>{{ $exhibit->id }}</td>
                    <td style="width: 80px;">
                        @php $photos = json_decode($exhibit->photos, true) ?? []; @endphp
                        @if(count($photos) > 0)
                            <img src="{{ $photos[0] }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                        @else
                            <i class="fas fa-camera fa-2x text-muted"></i>
                        @endif
                    </td>
                    <td><strong>{{ $exhibit->name }}</strong></td>
                    <td>{{ $exhibit->category->name ?? '-' }}</td>
                    <td>{{ $exhibit->year ?? '-' }}</td>
                    <td>
                        @if($exhibit->is_published)
                            <span class="badge bg-success">Опубликован</span>
                        @else
                            <span class="badge bg-secondary">Скрыт</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.exhibits.edit', $exhibit->id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.exhibits.destroy', $exhibit->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить экспонат?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Экспонатов пока нет</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="admin-table">
        {{ $exhibits->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mt-3">← Назад в админ-панель</a>
</div>
@endsection