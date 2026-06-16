@extends('layouts.app')

@section('content')
<!-- Герой-секция с фоном -->
<header class="hero-section" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('{{ asset('images/SaurMogila.jpg') }}') center/cover no-repeat; height: 500px; display: flex; align-items: center; justify-content: center; margin-bottom: 2rem;">
    <div class="container text-center text-white">
        <h1 class="display-3 fw-bold mb-3">
            @php
                $years = $timeSinceVictory['years'];
                $yearsText = '';
                if ($years % 10 == 1 && $years % 100 != 11) {
                    $yearsText = 'год';
                } elseif (($years % 10 >= 2 && $years % 10 <= 4) && ($years % 100 < 10 || $years % 100 >= 20)) {
                    $yearsText = 'года';
                } else {
                    $yearsText = 'лет';
                }
            @endphp
            {{ $years }} {{ $yearsText }} Победы!
        </h1>
        <p class="lead mb-4">Прошло {{ $timeSinceVictory['months'] }} мес. {{ $timeSinceVictory['days'] }} дн.</p>
        <p class="lead mb-4">Виртуальный музей истории Великой Отечественной войны 1941–1945 годов</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ url('exhibits') }}" class="btn btn-gold btn-lg">Смотреть экспонаты</a>
            <a href="{{ url('immortal-regiment') }}" class="btn btn-outline-light btn-lg">Бессмертный полк</a>
        </div>
    </div>
</header>

<!-- Статистика -->
<section class="container py-5">
    <div class="row text-center g-4 stats-section">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <i class="fas fa-gun fa-3x mb-3"></i>
                <h3 class="display-6 fw-bold" data-count="{{ $totalExhibits ?? 1250 }}">0</h3>
                <p class="text-muted">Экспонатов</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <i class="fas fa-users fa-3x mb-3"></i>
                <h3 class="display-6 fw-bold" data-count="{{ $totalVeterans ?? 3420 }}">0</h3>
                <p class="text-muted">Ветеранов в архиве</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <i class="fas fa-comments fa-3x mb-3"></i>
                <h3 class="display-6 fw-bold" data-count="{{ $totalComments ?? 1560 }}">0</h3>
                <p class="text-muted">Комментариев</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <i class="fas fa-dove fa-3x mb-3"></i>
                <h3 class="display-6 fw-bold">27 млн</h3>
                <p class="text-muted">Погибших в войне</p>
            </div>
        </div>
    </div>
</section>

<!-- Категории экспонатов -->
<section class="container py-5">
    <h2 class="section-title text-center mb-5">Категории экспонатов</h2>
    <div class="row g-4">
        @foreach($categories as $category)
        <div class="col-md-3 col-sm-6">
            <div class="category-card" onclick="location.href='{{ url('exhibits?category=' . $category->slug) }}'">
                <div class="category-img bg-img-placeholder">
                    <i class="fas {{ $category->icon ?? 'fa-folder' }} fa-4x"></i>
                </div>
                <h4>{{ $category->name }}</h4>
                <p>{{ $category->description ?? 'Исторические экспонаты' }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Последние экспонаты -->
<section class="container py-5">
    <h2 class="section-title text-center mb-5">Последние поступления</h2>
    <div class="row g-4">
        @foreach($latestExhibits as $exhibit)
        <div class="col-md-3 col-sm-6">
            <div class="exhibit-card">
                <div class="exhibit-img-placeholder" style="height: 180px; overflow: hidden;">
                    @php
                        $photos = json_decode($exhibit->photos, true) ?? [];
                    @endphp
                    @if(count($photos) > 0)
                        <img src="{{ $photos[0] }}" alt="{{ $exhibit->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <i class="fas fa-camera fa-3x" style="display: flex; align-items: center; justify-content: center; height: 100%;"></i>
                    @endif
                </div>
                <div class="exhibit-body">
                    <span class="badge-category">{{ $exhibit->category->name ?? '' }}</span>
                    <h5>{{ $exhibit->name }}</h5>
                    <p class="small">{{ Str::limit($exhibit->short_description ?? $exhibit->description, 100) }}</p>
                    <a href="{{ url('exhibits/' . $exhibit->slug) }}" class="btn btn-sm btn-outline-gold">Подробнее →</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Письмо с фронта -->
<section class="container py-5">
    <div class="row align-items-center bg-dark-section rounded-4 p-4 mx-0">
        <div class="col-md-8">
            <h2 class="text-white"><i class="fas fa-envelope-open-text me-2 text-gold"></i>Напишите письмо с фронта</h2>
            <p class="text-white-50">Представьте себя солдатом 1943 года. Напишите письмо родным и сохраните его как изображение в стиле военных лет.</p>
            <a href="{{ url('letter') }}" class="btn btn-gold mt-2">
                <i class="fas fa-feather-alt me-2"></i>Создать письмо
            </a>
        </div>
        <div class="col-md-4 text-center">
            <i class="fas fa-envelope fa-5x text-gold opacity-50"></i>
        </div>
    </div>
</section>

<!-- Тест -->
<section class="container py-5">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2 class="section-title">Проверьте свои знания</h2>
            <p>Пройдите интерактивный тест и узнайте, насколько хорошо вы помните историю Великой Отечественной войны.</p>
            <p class="text-muted">10 вопросов о главных битвах, героях и оружии Победы.</p>
            <a href="{{ url('quiz') }}" class="btn btn-gold btn-lg mt-2">
                <i class="fas fa-star-of-life me-2"></i>Пройти тест
            </a>
        </div>
        <div class="col-md-4 text-center">
            <i class="fas fa-pen-alt fa-5x text-gold"></i>
        </div>
    </div>
</section>

<!-- Обратная связь -->
<section class="bg-dark-section py-5">
    <div class="container text-center">
        <h2 class="mb-3">Помочь музею?</h2>
        <p class="mb-4">Поделитесь историей вашего героя или передайте семейные реликвии</p>
        <a href="{{ url('about') }}" class="btn btn-gold btn-lg">Связаться с нами</a>
    </div>
</section>
@endsection