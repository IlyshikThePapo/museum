@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2>Добавить сражение</h2>
            <a href="{{ route('admin.battles.index') }}" class="btn btn-sm btn-secondary mb-3">← Назад</a>
            <hr>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.battles.store') }}">
        @csrf

        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label">Название *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug (уникальный идентификатор) *</label>
                    <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" required>
                    <small class="text-muted">Пример: stalingrad, kursk, moscow</small>
                    @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Дата начала</label>
                            <input type="date" name="start_date" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Дата окончания</label>
                            <input type="date" name="end_date" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Место сражения</label>
                    <input type="text" name="location" class="form-control" placeholder="Сталинград, Курская дуга, Москва...">
                </div>

                <div class="mb-3">
                    <label class="form-label">Исход</label>
                    <input type="text" name="result" class="form-control" placeholder="Победа СССР">
                </div>

                <div class="mb-3">
                    <label class="form-label">Описание</label>
                    <textarea name="description" rows="5" class="form-control"></textarea>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-gold text-dark">
                        <strong>Координаты для карты</strong>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Широта (lat)</label>
                            <input type="text" name="lat" class="form-control" placeholder="Пример: 48.708">
                            <small class="text-muted">Для отображения на карте</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Долгота (lng)</label>
                            <input type="text" name="lng" class="form-control" placeholder="Пример: 44.513">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <button type="submit" class="btn btn-gold">Сохранить</button>
                <a href="{{ route('admin.battles.index') }}" class="btn btn-secondary">Отмена</a>
            </div>
        </div>
    </form>
</div>
@endsection