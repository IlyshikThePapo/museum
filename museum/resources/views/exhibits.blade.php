@extends('layouts.app')

@section('content')
<main class="pt-5 mt-4">
    <div class="container py-4">
        <div class="row">
            <!-- Фильтры -->
            <div class="col-lg-3 mb-4">
                <div class="filter-card p-3">
                    <h5><i class="fas fa-filter me-2"></i>Фильтры</h5>
                    <hr>
                    <form method="GET" action="{{ url('exhibits') }}" id="filterForm">
                        <label class="form-label">Категория</label>
                        <select class="form-select mb-3" name="category" id="categoryFilter" onchange="this.form.submit()">
                            <option value="">Все категории</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                        <label class="form-label">Поиск</label>
                        <input type="text" class="form-control mb-3" name="search" id="searchInput" value="{{ request('search') }}" placeholder="Поиск по названию...">
                        <button type="submit" class="btn btn-gold w-100">Применить</button>
                        <a href="{{ url('exhibits') }}" class="btn btn-outline-secondary w-100 mt-2">Сбросить</a>
                    </form>
                </div>
            </div>

            <!-- Список экспонатов -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Каталог экспонатов</h2>
                    <span class="text-muted">Найдено: {{ $exhibits->total() }} экспонатов</span>
                </div>
                <div class="row g-4">
                    @forelse($exhibits as $exhibit)
                    <div class="col-md-6 col-lg-4">
                        <div class="exhibit-card">
                            <!-- Фото -->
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
                                <h5 class="mt-2">{{ $exhibit->name }}</h5>
                                <p class="text-muted small">{{ $exhibit->year }}</p>
                                <p class="small">{{ Str::limit($exhibit->short_description ?? $exhibit->description, 100) }}</p>
                                <a href="{{ url('exhibits/' . $exhibit->slug) }}" class="btn btn-sm btn-outline-gold">Подробнее →</a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <p>Экспонатов не найдено</p>
                    </div>
                    @endforelse
                </div>
                
                <!-- Пагинация -->
                <div class="d-flex justify-content-center mt-5">
                    {{ $exhibits->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</main>
@endsection