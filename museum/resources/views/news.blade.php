@extends('layouts.app')

@section('content')
<main class="pt-5 mt-4">
    <div class="container py-4">
        <h1 class="section-title text-center mb-5">Новости музея</h1>
        
        <div class="row g-4">
            <!-- Новость 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="news-card">
                    <div class="news-img-placeholder">
                        <i class="fas fa-calendar-alt fa-3x"></i>
                    </div>
                    <div class="news-body">
                        <small class="text-gold">15 апреля 2024</small>
                        <h4>Открытие выставки «Оружие Победы»</h4>
                        <p>В главном зале музея открылась новая экспозиция, посвящённая стрелковому оружию Великой Отечественной войны...</p>
                        <a href="{{ url('news-detail') }}" class="read-more">Читать далее →</a>
                    </div>
                </div>
            </div>
            
            <!-- Новость 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="news-card">
                    <div class="news-img-placeholder">
                        <i class="fas fa-users fa-3x"></i>
                    </div>
                    <div class="news-body">
                        <small class="text-gold">10 апреля 2024</small>
                        <h4>Акция «Бессмертный полк онлайн»</h4>
                        <p>Присоединяйтесь к нашей акции! Разместите историю своего героя на сайте музея...</p>
                        <a href="{{ url('news-detail') }}" class="read-more">Читать далее →</a>
                    </div>
                </div>
            </div>
            
            <!-- Новость 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="news-card">
                    <div class="news-img-placeholder">
                        <i class="fas fa-chalkboard-user fa-3x"></i>
                    </div>
                    <div class="news-body">
                        <small class="text-gold">5 апреля 2024</small>
                        <h4>Лекция «Сталинградская битва»</h4>
                        <p>Приглашаем школьников и студентов на открытую лекцию о ключевом сражении войны...</p>
                        <a href="{{ url('news-detail') }}" class="read-more">Читать далее →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection