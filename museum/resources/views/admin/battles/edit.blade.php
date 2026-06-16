@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2>Редактировать сражение: {{ $battle->name }}</h2>
            <a href="{{ route('admin.battles.index') }}" class="btn btn-sm btn-secondary mb-3">← Назад</a>
            <hr>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.battles.update', $battle->id) }}">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label">Название *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $battle->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug *</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $battle->slug) }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Дата начала</label>
                            <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $battle->start_date) }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Дата окончания</label>
                            <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $battle->end_date) }}">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Место сражения</label>
                    <input type="text" name="location" class="form-control" value="{{ old('location', $battle->location) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Исход</label>
                    <input type="text" name="result" class="form-control" value="{{ old('result', $battle->result) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Описание</label>
                    <textarea name="description" rows="5" class="form-control">{{ old('description', $battle->description) }}</textarea>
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
                            <input type="text" name="lat" class="form-control" value="{{ old('lat', $battle->lat) }}" placeholder="Пример: 48.708">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Долгота (lng)</label>
                            <input type="text" name="lng" class="form-control" value="{{ old('lng', $battle->lng) }}" placeholder="Пример: 44.513">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <button type="submit" class="btn btn-gold">Сохранить изменения</button>
                <a href="{{ route('admin.battles.index') }}" class="btn btn-secondary">Отмена</a>
            </div>
        </div>
    </form>
</div>
@endsection