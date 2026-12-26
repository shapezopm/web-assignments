@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="mb-4">Добавить чайный купаж</h2>
            
          
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('store') }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label">Название купажа</label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Краткое описание</label>
                    <textarea name="description" id="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="category_id" class="form-label">Категория</label>
                    <select name="category_id" id="category_id" class="form-select" required>
                        <option value="">Выберите категорию...</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Состав купажа</label>
                    <div class="border p-3 rounded bg-white" style="max-height: 150px; overflow-y: auto;">
                        @foreach($ingredients as $ingredient)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="ingredients[]" value="{{ $ingredient->id }}" id="ing_{{ $ingredient->id }}"
                                    {{ is_array(old('ingredients')) && in_array($ingredient->id, old('ingredients')) ? 'checked' : '' }}>
                                <label class="form-check-label" for="ing_{{ $ingredient->id }}">
                                    {{ $ingredient->name }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label" name="cooking_time">Время заваривания (в минутах)</label>
                    <input type="number" name="cooking_time" id="cooking_time" class="form-control">
                </div>

                <div class="mb-5">
                    <label for="image" class="form-label">Фото напитка</label>
                    <input type="file" name="image" id="image" class="form-control">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Сохранить купаж</button>
                    <a href="{{ route('index') }}" class="btn btn-outline-secondary">Отмена</a>
                </div>
            </form>
        </div>
    </div>
@endsection