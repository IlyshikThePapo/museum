@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2>Панель администратора</h2>
            <hr>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">На модерации</h5>
                    <h2>{{ $pendingVeterans }}</h2>
                    <p>ветеранов</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Всего ветеранов</h5>
                    <h2>{{ $totalVeterans }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Экспонатов</h5>
                    <h2>{{ $totalExhibits }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Пользователей</h5>
                    <h2>{{ $totalUsers }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card text-white bg-secondary">
                <div class="card-body">
                    <h5 class="card-title">Сражений</h5>
                    <h2>{{ $totalBattles }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-dark">
                <div class="card-body">
                    <h5 class="card-title">Комментариев</h5>
                    <h2>{{ $totalComments }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.exhibits.index') }}" class="btn btn-gold">
                    <i class="fas fa-boxes me-2"></i>Управление экспонатами
                </a>
                <a href="{{ route('admin.battles.index') }}" class="btn btn-gold">
                    <i class="fas fa-map-marked-alt me-2"></i>Управление сражениями
                </a>
                <a href="{{ route('admin.veterans') }}" class="btn btn-gold">
                    <i class="fas fa-users me-2"></i>Управление ветеранами
                </a>
            </div>
        </div>
    </div>
</div>
@endsection