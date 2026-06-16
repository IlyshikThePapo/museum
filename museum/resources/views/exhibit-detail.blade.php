<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $exhibit->name }} | Музей Победы</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>

<!-- Навигация -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <i class="fas fa-medal me-2"></i>
            <span>Музей Победы</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Главная</a></li>
                <li class="nav-item"><a class="nav-link active" href="{{ url('exhibits') }}">Экспонаты</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('immortal-regiment') }}">Бессмертный полк</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('news') }}">Новости</a></li>
                
                @guest
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Личный кабинет</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('login') }}">Вход</a></li>
                            <li><a class="dropdown-item" href="{{ route('register') }}">Регистрация</a></li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">Личный кабинет</a></li>
                            <li><a class="dropdown-item" href="{{ route('veteran.create') }}">Добавить ветерана</a></li>
                            @if(Auth::user()->role === 'admin')
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Админ панель</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item" style="background: none; border: none; width: 100%; text-align: left;">
                                        Выйти
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5 mt-4">
    <div class="row">
        <!-- Фото -->
        <div class="col-lg-6 mb-4">
            <div class="detail-image-placeholder bg-dark text-white p-5 text-center rounded">
                @php
                    $photos = json_decode($exhibit->photos, true) ?? [];
                @endphp
                @if(count($photos) > 0)
                    <img src="{{ $photos[0] }}" alt="{{ $exhibit->name }}" class="img-fluid rounded" style="max-height: 400px; width: auto; object-fit: contain;">
                @else
                    <i class="fas fa-camera fa-5x mb-3"></i>
                    <p>Нет фото</p>
                @endif
            </div>
        </div>
        
        <!-- Информация -->
        <div class="col-lg-6">
            <span class="badge-category d-inline-block mb-2">{{ $exhibit->category->name ?? '' }}</span>
            <h1 class="display-6">{{ $exhibit->name }}</h1>
            <p class="text-muted">{{ $exhibit->year }} · {{ $exhibit->origin_place ?? 'Место не указано' }}</p>
            
            <h5>Описание</h5>
            <p>{{ $exhibit->description }}</p>
            
            <h5 class="mt-4">Характеристики</h5>
            <ul>
                <li><strong>Год создания:</strong> {{ $exhibit->year ?? 'не указан' }}</li>
                <li><strong>Место создания:</strong> {{ $exhibit->origin_place ?? 'не указано' }}</li>
                <li><strong>Место хранения:</strong> {{ $exhibit->storage_location ?? 'не указано' }}</li>
            </ul>
            
            <a href="{{ url('exhibits') }}" class="btn btn-outline-secondary mt-3">
                <i class="fas fa-arrow-left me-2"></i>Назад к экспонатам
            </a>
        </div>
    </div>
</div>

<<!-- ================ БЛОК КОММЕНТАРИЕВ ================ -->
<div class="container mt-5 pt-4 border-top">
    <h4><i class="fas fa-comments me-2"></i>Комментарии ({{ $exhibit->comments->count() }})</h4>
    
    @auth
        <form method="POST" action="{{ route('comments.store', $exhibit->id) }}" class="mt-3">
            @csrf
            <div class="mb-2">
                <textarea name="content" class="form-control" rows="3" placeholder="Оставьте свой комментарий..." required></textarea>
            </div>
            <button type="submit" class="btn btn-gold btn-sm">Отправить</button>
            <small class="text-muted ms-2">Комментарии проходят модерацию</small>
        </form>
    @else
        <p class="text-muted mt-3">Чтобы оставить комментарий, <a href="{{ route('login') }}">войдите</a> или <a href="{{ route('register') }}">зарегистрируйтесь</a>.</p>
    @endauth
    
    <div class="mt-4">
        @forelse($exhibit->comments as $comment)
        <div class="comment-item d-flex gap-3 py-3 border-bottom">
            <div class="comment-avatar flex-shrink-0">
                <i class="fas fa-user-circle fa-2x text-gold"></i>
            </div>
            <div>
                <div class="comment-header">
                    <strong>{{ $comment->user->name ?? 'Удалённый пользователь' }}</strong>
                    <span class="text-muted small ms-2">
                        {{ $comment->created_at ? $comment->created_at->format('d.m.Y H:i') : 'Дата не указана' }}
                    </span>
                </div>
                <p class="mb-0">{{ $comment->content }}</p>
            </div>
        </div>
        @empty
        <p class="text-muted">Пока нет комментариев. Будьте первым!</p>
        @endforelse
    </div>
</div>
<!-- ================ ПОХОЖИЕ ЭКСПОНАТЫ ================ -->
@if(isset($relatedExhibits) && $relatedExhibits->count() > 0)
<div class="container mt-5 pt-4 border-top">
    <h4><i class="fas fa-link me-2"></i>Похожие экспонаты</h4>
    <div class="row g-4 mt-2">
        @foreach($relatedExhibits as $related)
        <div class="col-md-3 col-sm-6">
            <div class="exhibit-card">
                <div class="exhibit-img-placeholder" style="height: 150px; overflow: hidden;">
                    @php $photos = json_decode($related->photos, true) ?? []; @endphp
                    @if(count($photos) > 0)
                        <img src="{{ $photos[0] }}" alt="{{ $related->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <i class="fas fa-camera fa-2x" style="display: flex; align-items: center; justify-content: center; height: 100%;"></i>
                    @endif
                </div>
                <div class="exhibit-body p-2">
                    <h6>{{ $related->name }}</h6>
                    <a href="{{ url('exhibits/' . $related->slug) }}" class="btn btn-sm btn-outline-gold">Смотреть</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
<footer class="footer">
    <div class="container text-center py-4">
        <small>&copy; 2026 Музей Победы. Все права защищены.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>