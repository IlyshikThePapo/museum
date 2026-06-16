<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить ветерана — Музей Победы</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">Музей Победы</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Главная</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('exhibits') }}">Экспонаты</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('immortal-regiment') }}">Бессмертный полк</a></li>
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">{{ Auth::user()->name }}</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">Личный кабинет</a></li>
                            <li><a class="dropdown-item" href="{{ route('veteran.create') }}">Добавить ветерана</a></li>
                            @if(Auth::user()->role === 'admin')
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Админ панель</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Выйти</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Вход</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Регистрация</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5 mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-gold text-dark">
                    <h3 class="mb-0"><i class="fas fa-user-plus me-2"></i>Добавить ветерана в Бессмертный полк</h3>
                </div>
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        </div>
                    @endif

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Все записи проходят модерацию перед публикацией. Статус вашей заявки можно отследить в личном кабинете.
                    </div>

                    <form method="POST" action="{{ route('veteran.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Фамилия *</label>
                                <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}" required>
                                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Имя *</label>
                                <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}" required>
                                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Отчество</label>
                                <input type="text" name="patronymic" class="form-control" value="{{ old('patronymic') }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Дата рождения</label>
                                <input type="date" name="birth_date" class="form-control @error('birth_date') is-invalid @enderror" value="{{ old('birth_date') }}">
                                @error('birth_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Дата смерти</label>
                                <input type="date" name="death_date" class="form-control @error('death_date') is-invalid @enderror" value="{{ old('death_date') }}">
                                @error('death_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Воинское звание</label>
                                <select name="rank" class="form-select">
                                    <option value="">Выберите звание</option>
                                    <option>Рядовой</option>
                                    <option>Ефрейтор</option>
                                    <option>Младший сержант</option>
                                    <option>Сержант</option>
                                    <option>Старший сержант</option>
                                    <option>Старшина</option>
                                    <option>Лейтенант</option>
                                    <option>Старший лейтенант</option>
                                    <option>Капитан</option>
                                    <option>Майор</option>
                                    <option>Подполковник</option>
                                    <option>Полковник</option>
                                    <option>Генерал</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Род войск</label>
                                <input type="text" name="military_branch" class="form-control" placeholder="Пехота, артиллерия, танковые войска..." value="{{ old('military_branch') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Описание подвига *</label>
                            <textarea name="feat_description" rows="6" class="form-control @error('feat_description') is-invalid @enderror" required>{{ old('feat_description') }}</textarea>
                            @error('feat_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Награды</label>
                            <textarea name="awards" rows="3" class="form-control" placeholder="Орден Красной Звезды, Медаль За отвагу...">{{ old('awards') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Фотография ветерана</label>
                            <input type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp">
                            <small class="text-muted">Формат: JPG, PNG, WebP. Максимум 2 МБ</small>
                            @error('photo')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>

                        <hr class="my-4">

                        <div class="alert alert-warning">
                            <i class="fas fa-shield-alt me-2"></i>
                            Нажимая «Отправить на модерацию», вы подтверждаете достоверность предоставленной информации.
                        </div>

                        <button type="submit" class="btn btn-gold w-100">
                            <i class="fas fa-paper-plane me-2"></i>Отправить на модерацию
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="footer">
    <div class="container text-center py-4">
        <small>&copy; 2024 Музей Победы. Все права защищены.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>