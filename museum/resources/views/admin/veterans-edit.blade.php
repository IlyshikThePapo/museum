@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-gold text-dark">
                    <h3 class="mb-0"><i class="fas fa-edit me-2"></i>Редактировать ветерана</h3>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.veterans.update', $veteran->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Фамилия *</label>
                                <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $veteran->last_name) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Имя *</label>
                                <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $veteran->first_name) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Отчество</label>
                                <input type="text" name="patronymic" class="form-control" value="{{ old('patronymic', $veteran->patronymic) }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Дата рождения</label>
                                <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', $veteran->birth_date) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Дата смерти</label>
                                <input type="date" name="death_date" class="form-control" value="{{ old('death_date', $veteran->death_date) }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Воинское звание</label>
                                <select name="rank" class="form-select">
                                    <option value="">Выберите звание</option>
                                    <option value="Рядовой" {{ $veteran->rank == 'Рядовой' ? 'selected' : '' }}>Рядовой</option>
                                    <option value="Ефрейтор" {{ $veteran->rank == 'Ефрейтор' ? 'selected' : '' }}>Ефрейтор</option>
                                    <option value="Сержант" {{ $veteran->rank == 'Сержант' ? 'selected' : '' }}>Сержант</option>
                                    <option value="Лейтенант" {{ $veteran->rank == 'Лейтенант' ? 'selected' : '' }}>Лейтенант</option>
                                    <option value="Капитан" {{ $veteran->rank == 'Капитан' ? 'selected' : '' }}>Капитан</option>
                                    <option value="Майор" {{ $veteran->rank == 'Майор' ? 'selected' : '' }}>Майор</option>
                                    <option value="Подполковник" {{ $veteran->rank == 'Подполковник' ? 'selected' : '' }}>Подполковник</option>
                                    <option value="Полковник" {{ $veteran->rank == 'Полковник' ? 'selected' : '' }}>Полковник</option>
                                    <option value="Генерал" {{ $veteran->rank == 'Генерал' ? 'selected' : '' }}>Генерал</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Род войск</label>
                                <input type="text" name="military_branch" class="form-control" value="{{ old('military_branch', $veteran->military_branch) }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Описание подвига *</label>
                            <textarea name="feat_description" rows="6" class="form-control" required>{{ old('feat_description', $veteran->feat_description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Награды</label>
                            <textarea name="awards" rows="3" class="form-control">{{ old('awards', $veteran->awards) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Фотография</label>
                            @if($veteran->photo_url)
                                <div class="mb-2">
                                    <img src="{{ $veteran->photo_url }}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                </div>
                            @endif
                            <input type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp">
                            <small class="text-muted">Оставьте пустым, если не хотите менять фото</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Статус</label>
                            <select name="status" class="form-select">
                                <option value="pending" {{ $veteran->status == 'pending' ? 'selected' : '' }}>На модерации</option>
                                <option value="approved" {{ $veteran->status == 'approved' ? 'selected' : '' }}>Одобрен</option>
                                <option value="rejected" {{ $veteran->status == 'rejected' ? 'selected' : '' }}>Отклонён</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-gold">Сохранить изменения</button>
                        <a href="{{ route('admin.veterans') }}" class="btn btn-secondary">Отмена</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection