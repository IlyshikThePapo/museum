<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $veteran->last_name }} {{ $veteran->first_name }} | Музей Победы</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>

 <!-- Навигация -->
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
                    <li class="nav-item"><a class="nav-link" href="{{ url('exhibits') }}">Экспонаты</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ url('immortal-regiment') }}">Бессмертный полк</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('news') }}">Новости</a></li>
                    
                    @guest
                        <!-- Гость не авторизован -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Личный кабинет</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('login') }}">Вход</a></li>
                                <li><a class="dropdown-item" href="{{ route('register') }}">Регистрация</a></li>
                            </ul>
                        </li>
                    @else
                        <!-- Авторизованный пользователь -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}">Личный кабинет</a></li>
                                <li><a class="dropdown-item" href="{{ url('veteran-add') }}">Добавить ветерана</a></li>
                                @if(Auth::user()->role === 'admin')
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ url('admin/dashboard') }}">Админ панель</a></li>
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
        <div class="col-lg-4 mb-4">
            <div class="veteran-photo-placeholder bg-dark text-white p-5 text-center rounded">
                <i class="fas fa-user-circle fa-8x"></i>
            </div>
        </div>
        <div class="col-lg-8">
            <h1 class="display-6">{{ $veteran->last_name }} {{ $veteran->first_name }} {{ $veteran->patronymic }}</h1>
            <p class="lead text-gold">{{ $veteran->rank ?? 'Звание не указано' }}</p>
            <p><strong>Даты жизни:</strong> {{ $veteran->birth_date ?? '?' }} — {{ $veteran->death_date ?? '?' }}</p>
            
            <h5 class="mt-4">Подвиг</h5>
            <div class="feat-block p-3 bg-light border-start border-gold border-4">
                <p>{{ $veteran->feat_description }}</p>
            </div>
            
            <h5 class="mt-4">Награды</h5>
            <p>{{ $veteran->awards ?? 'Нет данных' }}</p>
            
            <a href="{{ url('immortal-regiment') }}" class="btn btn-outline-secondary mt-3">
                <i class="fas fa-arrow-left me-2"></i>Назад к списку
            </a>
        </div>
    </div>
</div>

<footer class="footer">
    <div class="container text-center py-4">
        <small>&copy; 2026 Музей Победы. Все права защищены.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>