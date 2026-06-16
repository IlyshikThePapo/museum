@extends('layouts.app')

@section('content')
<main class="pt-5 mt-4">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h1 class="display-5">Бессмертный полк</h1>
            <p class="lead">Сохраним память о героях нашей семьи вместе</p>
            <a href="{{ route('veteran.create') }}" class="btn btn-gold btn-lg mt-3">
                <i class="fas fa-plus-circle me-2"></i>Добавить ветерана
            </a>
        </div>

        <!-- Поиск по ветеранам -->
        <div class="row justify-content-center mb-5">
            <div class="col-md-8">
                <form method="GET" action="{{ url('immortal-regiment') }}" id="searchForm">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-lg" name="search" id="veteranSearch" value="{{ request('search') }}" placeholder="Поиск по фамилии героя...">
                        <button type="submit" class="btn btn-gold"><i class="fas fa-search"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Список ветеранов -->
        <div class="row g-4">
            @forelse($veterans as $veteran)
            <div class="col-md-6 col-lg-4">
                <div class="veteran-card h-100">
                    <div class="veteran-img-placeholder text-center p-4">
                        @if($veteran->photo_url)
                            <img src="{{ $veteran->photo_url }}" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover; border: 3px solid #c9a03d;">
                        @else
                            <i class="fas fa-user-circle fa-6x text-gold"></i>
                        @endif
                    </div>
                    <div class="veteran-body p-3">
                        <h5>{{ $veteran->last_name }} {{ $veteran->first_name }} {{ $veteran->patronymic }}</h5>
                        <p class="text-muted small mb-1">{{ $veteran->rank ?? 'Звание не указано' }}</p>
                        <p class="small">{{ \Illuminate\Support\Str::limit($veteran->feat_description, 100) }}</p>
                        <a href="{{ url('veteran/' . $veteran->id) }}" class="btn btn-sm btn-outline-gold mt-2">Подробнее →</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <p>Ветеранов не найдено</p>
                <a href="{{ route('veteran.create') }}" class="btn btn-gold mt-3">Добавить ветерана</a>
            </div>
            @endforelse
        </div>
        
        <!-- Пагинация -->
        <div class="d-flex justify-content-center mt-5">
            {{ $veterans->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    </div>
</main>
@endsection