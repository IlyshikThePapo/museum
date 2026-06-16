@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2>Модерация комментариев</h2>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-secondary mb-3">← Назад</a>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Автор</th>
                    <th>Экспонат</th>
                    <th>Текст</th>
                    <th>Дата</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($comments as $comment)
                <tr>
                    <td>{{ $comment->user->name ?? 'Удалён' }}</td>
                    <td>{{ $comment->exhibit->name ?? 'Удалён' }}</td>
                    <td>{{ Str::limit($comment->content, 50) }}</td>
                    <td>{{ $comment->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        @if($comment->status == 'pending')
                            <span class="badge bg-warning">На модерации</span>
                        @elseif($comment->status == 'approved')
                            <span class="badge bg-success">Одобрен</span>
                        @else
                            <span class="badge bg-danger">Отклонён</span>
                        @endif
                    </td>
                    <td>
                        @if($comment->status == 'pending')
                            <form action="{{ route('admin.comments.approve', $comment->id) }}" method="POST" style="display:inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">✅ Одобрить</button>
                            </form>
                            <form action="{{ route('admin.comments.reject', $comment->id) }}" method="POST" style="display:inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger">❌ Отклонить</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    {{ $comments->links() }}
</div>
@endsection