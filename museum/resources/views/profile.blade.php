@extends('layouts.app')

@section('content')
<div class="container py-5 mt-4">
    <div class="row">
        <!-- Боковое меню -->
        <div class="col-lg-3 mb-4">
            <div class="profile-sidebar">
                <div class="text-center mb-3">
                    <i class="fas fa-user-circle fa-5x text-gold"></i>
                    <h5 class="mt-2">{{ Auth::user()->name }}</h5>
                    <small class="text-muted">Зарегистрирован: {{ Auth::user()->created_at->format('d.m.Y') }}</small>
                </div>
                <hr>
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('dashboard') }}"><i class="fas fa-user me-2"></i>Мой профиль</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('my.veterans') }}"><i class="fas fa-star me-2"></i>Мои ветераны</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-heart me-2"></i>Избранное</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-comment me-2"></i>Мои комментарии</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link text-danger" style="background: none; border: none; width: 100%; text-align: left;">
                                <i class="fas fa-sign-out-alt me-2"></i>Выйти
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Основной контент -->
        <div class="col-lg-9">
            <div class="profile-content">
                <h3>Добро пожаловать, {{ Auth::user()->name }}!</h3>
                <p>Здесь вы можете управлять вашими данными и просматривать активность на сайте.</p>
                
                <div class="row stats-row mt-4">
                    <div class="col-md-4">
                        <div class="stat-box">
                            <i class="fas fa-user-plus fa-2x"></i>
                            <h4>{{ App\Models\Veteran::where('user_id', Auth::id())->count() }}</h4>
                            <small>Добавлено ветеранов</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-box">
                            <i class="fas fa-heart fa-2x"></i>
                            <h4>{{ App\Models\Favorite::where('user_id', Auth::id())->count() }}</h4>
                            <small>В избранном</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-box">
                            <i class="fas fa-comment fa-2x"></i>
                            <h4>{{ App\Models\Comment::where('user_id', Auth::id())->count() }}</h4>
                            <small>Комментариев</small>
                        </div>
                    </div>
                </div>

                <h5 class="mt-4">Недавно добавленные ветераны</h5>
                <div class="recent-veterans">
                    @php
                        $recentVeterans = App\Models\Veteran::where('user_id', Auth::id())
                            ->orderBy('created_at', 'desc')
                            ->limit(3)
                            ->get();
                    @endphp
                    @forelse($recentVeterans as $veteran)
                        <div class="recent-item">
                            {{ $veteran->last_name }} {{ $veteran->first_name }} {{ $veteran->patronymic }} 
                            — добавлен {{ $veteran->created_at->format('d.m.Y') }}
                        </div>
                    @empty
                        <div class="recent-item">Вы ещё не добавляли ветеранов</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection