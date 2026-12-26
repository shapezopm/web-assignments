@extends('layouts.app')

@section('content')

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}

        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif
    <div class="tea-intro"><p class="small text-uppercase fw-semibold text-secondary mb-2">Чай • травы • специи</p><div class="d-flex justify-content-between align-items-center mb-0">
        <h1>Чайная коллекция</h1>
        <a href="{{ route('create') }}" class="btn btn-primary">Добавить купаж</a>
    </div>

    </div>
    <div class="row">
        @forelse($recipes as $recipe)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    @if($recipe->image_path)
                        <img src="{{ asset('storage/' . $recipe->image_path) }}" class="card-img-top" alt="{{ $recipe->title }}" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                            Нет фото
                        </div>
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">{{ $recipe->title }}</h5>
                        
                        <p class="card-text mb-1">
                            <small class="text-muted">Категория: {{ $recipe->category->name ?? 'Без категории' }}</small>
                        </p>
                        <p class="card-text mb-3">
                            <small class="text-muted">Автор: {{ $recipe->user->name ?? 'Аноним' }}</small>
                        </p>

                        <p class="card-text">{{ Str::limit($recipe->description, 80) }}</p>
                    </div>
                    
                    <div class="card-footer bg-white border-top-0 d-flex justify-content-between">
                        <a href="{{ route('recipes.show', $recipe->id) }}" class="btn btn-sm btn-outline-info">Смотреть</a>
                        <div>
                            <a href="{{ route('recipes.edit', $recipe->id) }}" class="btn btn-sm btn-outline-warning">Изменить</a>
                            <form action="{{ route('recipes.destroy', $recipe->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить купаж?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Купажей пока нет. Добавьте первый чайный купаж!</div>
            </div>
        @endforelse
    </div>
@endsection