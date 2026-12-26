@extends('layouts.app')
@section('content')
        <div class="card">
                <div class="container py-4">
                    <div class="card shadow-sm">
                        @if($recipe->image_path)
                        <div class="card shadow-sm mx-auto" style="max-width: 900px;">
        <img class="card-img-top" src="{{ asset('storage/' . $recipe->image_path )}}" alt="{{ $recipe->title}}" style="height: 350px; object-fit: cover;">
        </div>
        @endif
        <div class="card-body">
        <h1 class="card-title">{{ $recipe->title }}</h1>
        <p class="card-text">{{ $recipe->description }} </p> 
        <p class="text-muted"> 
        Время заваривания: {{ $recipe->cooking_time }} минут
        </p>

        <p class="mb-1"><strong>Категория:</strong> {{ $recipe->category->name ?? 'Без категории' }}</p>
        <p><strong>Состав:</strong> {{ $recipe->ingredients->pluck('name')->implode(', ') }}</p>
        <a href="{{ route('index') }}" class="btn btn-secondary">Назад</a>
        </div>
        </div>
        </div>
        </div>
        @endsection
