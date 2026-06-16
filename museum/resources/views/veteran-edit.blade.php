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
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Вы можете редактировать ветерана только до его одобрения администратором.
                    </div>

                    <form method="POST" action="{{ route('veteran.update', $veteran->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Фамилия *</label>
                                <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name', $veteran->last_name) }}" required>
                                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Имя *</label>
                                <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name', $veteran->first_name) }}" required>
                                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
                                    <option value="Младший сержант" {{ $veteran->rank == 'Младший сержант' ? 'selected' : '' }}>Младший сержант</option>
                                    <option value="Сержант" {{ $veteran->rank == 'Сержант' ? 'selected' : '' }}>Сержант</option>
                                    <option value="Старший сержант" {{ $veteran->rank == 'Старший сержант' ? 'selected' : '' }}>Старший сержант</option>
                                    <option value="Старшина" {{ $veteran->rank == 'Старшина' ? 'selected' : '' }}>Старшина</option>
                                    <option value="Лейтенант" {{ $veteran->rank == 'Лейтенант' ? 'selected' : '' }}>Лейтенант</option>
                                    <option value="Старший лейтенант" {{ $veteran->rank == 'Старший лейтенант' ? 'selected' : '' }}>Старший лейтенант</option>
                                    <option value="Капитан" {{ $veteran->rank == 'Капитан' ? 'selected' : '' }}>Капитан</option>
                                    <option value="Майор" {{ $veteran->rank == 'Майор' ? 'selected' : '' }}>Майор</option>
                                    <option value="Подполковник" {{ $veteran->rank == 'Подполковник' ? 'selected' : '' }}>Подполковник</option>
                                    <option value="Полковник" {{ $veteran->rank == 'Полковник' ? 'selected' : '' }}>Полковник</option>
                                    <option value="Генерал" {{ $veteran->rank == 'Генерал' ? 'selected' : '' }}>Генерал</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Род войск</label>
                                <input type="text" name="military_branch" class="form-control" value="{{ old('military_branch', $veteran->military_branch) }}" placeholder="Пехота, артиллерия, танковые войска...">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Описание подвига *</label>
                            <textarea name="feat_description" rows="6" class="form-control @error('feat_description') is-invalid @enderror" required>{{ old('feat_description', $veteran->feat_description) }}</textarea>
                            @error('feat_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Награды</label>
                            <textarea name="awards" rows="3" class="form-control" placeholder="Орден Красной Звезды, Медаль За отвагу...">{{ old('awards', $veteran->awards) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Фотография ветерана</label>
                            @if($veteran->photo_url)
                                <div class="mb-2">
                                    <img src="{{ $veteran->photo_url }}" style="width: 120px; height: 120px; object-fit: cover; border-radius: 8px; border: 2px solid #c9a03d;">
                                </div>
                            @endif
                            <input type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp">
                            <small class="text-muted">Формат: JPG, PNG, WebP. Максимум 2 МБ</small>
                            @error('photo')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        <hr class="my-4">

                        <button type="submit" class="btn btn-gold w-100">
                            <i class="fas fa-save me-2"></i>Сохранить изменения
                        </button>
                        <a href="{{ route('my.veterans') }}" class="btn btn-secondary w-100 mt-2">Отмена</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection