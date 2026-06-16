@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2>Добавить экспонат</h2>
            <a href="{{ route('admin.exhibits.index') }}" class="btn btn-sm btn-secondary mb-3">← Назад</a>
            <hr>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.exhibits.store') }}" enctype="multipart/form-data">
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
                    <small class="text-muted">Пример: t-34, ppsh-41, za-otvagu</small>
                    @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Категория *</label>
                            <select name="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Выберите категорию --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Сражение</label>
                            <select name="battle_id" class="form-control">
                                <option value="">-- Не связано --</option>
                                @foreach($battles as $battle)
                                    <option value="{{ $battle->id }}">{{ $battle->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Краткое описание</label>
                    <textarea name="short_description" rows="3" class="form-control"></textarea>
                    <small class="text-muted">Показывается в карточках (до 500 символов)</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Полное описание *</label>
                    <textarea name="description" rows="6" class="form-control @error('description') is-invalid @enderror" required></textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-header bg-gold text-dark">
                        <strong>Фотографии</strong>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Загрузить фото</label>
                            <input type="file" name="photos[]" class="form-control" multiple accept="image/*">
                            <small class="text-muted">Можно выбрать несколько. JPG, PNG, WebP до 2 МБ</small>
                        </div>
                        <div id="imagePreview" class="mt-2 d-flex flex-wrap gap-2"></div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-gold text-dark">
                        <strong>Характеристики</strong>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Год создания</label>
                            <input type="text" name="year" class="form-control" placeholder="1941">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Место создания</label>
                            <input type="text" name="origin_place" class="form-control" placeholder="СССР, Москва">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Место хранения</label>
                            <input type="text" name="storage_location" class="form-control" placeholder="Зал №4, витрина 1">
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="is_published" class="form-check-input" value="1" checked>
                            <label class="form-check-label">Опубликовать (виден на сайте)</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <button type="submit" class="btn btn-gold">Сохранить экспонат</button>
                <a href="{{ route('admin.exhibits.index') }}" class="btn btn-secondary">Отмена</a>
            </div>
        </div>
    </form>
</div>

<script>
    document.querySelector('input[name="photos[]"]').addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        const files = Array.from(e.target.files);
        files.forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.width = '80px';
                img.style.height = '80px';
                img.style.objectFit = 'cover';
                img.style.borderRadius = '8px';
                img.style.border = '2px solid #c9a03d';
                preview.appendChild(img);
            }
            reader.readAsDataURL(file);
        });
    });
</script>
@endsection