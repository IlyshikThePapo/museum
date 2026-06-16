@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2>Редактировать экспонат: {{ $exhibit->name }}</h2>
            <a href="{{ route('admin.exhibits.index') }}" class="btn btn-sm btn-secondary mb-3">← Назад</a>
            <hr>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.exhibits.update', $exhibit->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label">Название *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $exhibit->name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug *</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $exhibit->slug) }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Категория *</label>
                            <select name="category_id" class="form-control" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $exhibit->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Сражение</label>
                            <select name="battle_id" class="form-control">
                                <option value="">-- Не связано --</option>
                                @foreach($battles as $battle)
                                    <option value="{{ $battle->id }}" {{ $exhibit->battle_id == $battle->id ? 'selected' : '' }}>
                                        {{ $battle->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Краткое описание</label>
                    <textarea name="short_description" rows="3" class="form-control">{{ old('short_description', $exhibit->short_description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Полное описание *</label>
                    <textarea name="description" rows="6" class="form-control" required>{{ old('description', $exhibit->description) }}</textarea>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-header bg-gold text-dark">
                        <strong>Фотографии</strong>
                    </div>
                    <div class="card-body">
                        @php $photos = json_decode($exhibit->photos, true) ?? []; @endphp

                        @if(count($photos) > 0)
                            <div class="mb-3">
                                <label class="form-label">Текущие фото</label>
                                <div class="row">
                                    @foreach($photos as $photo)
                                    <div class="col-6 mb-2">
                                        <img src="{{ $photo }}" class="img-fluid rounded" style="height: 80px; width: 100%; object-fit: cover;">
                                        <div class="form-check mt-1">
                                            <input type="checkbox" name="delete_photos[]" value="{{ $photo }}" class="form-check-input" id="del_{{ $loop->index }}">
                                            <label class="form-check-label text-danger small" for="del_{{ $loop->index }}">Удалить</label>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Добавить новые фото</label>
                            <input type="file" name="photos[]" class="form-control" multiple accept="image/*">
                            <small class="text-muted">JPG, PNG, WebP до 2 МБ</small>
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
                            <input type="text" name="year" class="form-control" value="{{ old('year', $exhibit->year) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Место создания</label>
                            <input type="text" name="origin_place" class="form-control" value="{{ old('origin_place', $exhibit->origin_place) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Место хранения</label>
                            <input type="text" name="storage_location" class="form-control" value="{{ old('storage_location', $exhibit->storage_location) }}">
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="is_published" class="form-check-input" value="1" {{ $exhibit->is_published ? 'checked' : '' }}>
                            <label class="form-check-label">Опубликовать</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <button type="submit" class="btn btn-gold">Сохранить изменения</button>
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