
@extends('layouts.app')

@section('title', 'Аналитика автосалона')

@section('content')

    <h1>Аналитика автосалона</h1>

    <p class="text-secondary mb-4">
        Выберите аналитический запрос для просмотра данных.
    </p>

    <div class="row">

        <div class="col-md-6 col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Покупатели</h5>
                    <p class="card-text">
                        Количество заказов каждого покупателя.
                    </p>
                    <a href="{{ route('analytics.customers') }}" class="btn btn-primary">
                        Посмотреть
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Заказы</h5>
                    <p class="card-text">
                        Список заказов и их стоимость.
                    </p>
                    <a href="{{ route('analytics.orders') }}" class="btn btn-primary">
                        Посмотреть
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Топ-3 клиента</h5>
                    <p class="card-text">
                        Клиенты с наибольшими расходами.
                    </p>
                    <a href="{{ route('analytics.top') }}" class="btn btn-primary">
                        Посмотреть
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Средний чек</h5>
                    <p class="card-text">
                        Средняя стоимость одного заказа.
                    </p>
                    <a href="{{ route('analytics.average') }}" class="btn btn-primary">
                        Посмотреть
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Самый дорогой автомобиль</h5>
                    <p class="card-text">
                        Автомобиль с максимальной стоимостью.
                    </p>
                    <a href="{{ route('analytics.expensive') }}" class="btn btn-primary">
                        Посмотреть
                    </a>
                </div>
            </div>
        </div>

    </div>

@endsection
