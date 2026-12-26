<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Регистрация</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/readroom.css') }}">
</head>
<body class="bg-light">
<header class="readroom-bar"><div class="container"><a class="readroom-brand" href="{{ route('books.index') }}">ReadRoom</a></div></header>

<div class="container py-5">
    <div class="card mx-auto shadow-sm" style="max-width: 450px">
        <div class="card-body p-4">
            <h2 class="mb-4">Регистрация</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Имя</label>
                    <input class="form-control" name="name" value="{{ old('name') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input class="form-control" type="email" name="email" value="{{ old('email') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Пароль</label>
                    <input class="form-control" type="password" name="password">
                </div>

               

                <button class="btn btn-primary w-100">Зарегистрироваться</button>
            </form>

            <a href="{{ route('login') }}" class="d-block mt-3">Уже есть аккаунт? Войти</a>
        </div>
    </div>
</div>

</body>
</html>