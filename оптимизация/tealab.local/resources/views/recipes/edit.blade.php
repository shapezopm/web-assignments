@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <h2 class="mb-4">Редактирование купажа</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('recipes.update', $recipe->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="card p-4 shadow-sm">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Название купажа</label>
                <input type="text" name="title"
                       class="form-control"
                       value="{{ old('title', $recipe->title) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Описание</label>
                <textarea name="description"
                          class="form-control"
                          rows="4">{{ old('description', $recipe->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Категория</label>
                <select name="category_id" class="form-select">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $recipe->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Состав купажа</label>

                @foreach($ingredients as $ingredient)
                    <div class="form-check">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="ingredients[]"
                            value="{{ $ingredient->id }}"
                            id="ing_{{ $ingredient->id }}"
                            {{ in_array($ingredient->id, old('ingredients', $recipe->ingredients->pluck('id')->toArray())) ? 'checked' : '' }}
                        >

                        <label class="form-check-label" for="ing_{{ $ingredient->id }}">
                            {{ $ingredient->name }}
                        </label>
                    </div>
                @endforeach
            </div>

            <div class="mb-3">
                <label class="form-label">Время заваривания (минуты)</label>
                <input type="number" name="cooking_time"
                       class="form-control"
                       value="{{ old('cooking_time', $recipe->cooking_time) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Новое фото</label>

                @if($recipe->image_path)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $recipe->image_path) }}"
                             style="max-width: 200px; border-radius: 8px;">
                    </div>
                @endif

                <input type="file" name="image" class="form-control">
                <small class="text-muted">Если не выбирать новое фото, старое сохранится.</small>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    Сохранить изменения
                </button>

                <a href="{{ route('recipes.show', $recipe->id) }}"
                   class="btn btn-secondary">
                    Отмена
                </a>
            </div>
        </form>
    </div>
</div>
@endsection