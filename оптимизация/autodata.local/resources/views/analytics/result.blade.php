
@extends('layouts.app')

@section('title', $title)

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>{{ $title }}</h1>
            <p class="text-secondary">{{ $description }}</p>
        </div>

        <a href="{{ route('home') }}" class="btn btn-secondary">
            На главную
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">

            <thead>
                <tr>
                    @foreach ($columns as $key => $label)
                        <th>{{ $label }}</th>
                    @endforeach
                </tr>
            </thead>

            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        @foreach ($columns as $key => $label)
                            <td>
                                @if (in_array($key, ['total_amount', 'total_spent', 'average_check', 'price']))
                                    {{ number_format((float) $row->$key, 2, ',', ' ') }} ₽
                                @else
                                    {{ $row->$key }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($columns) }}" class="text-center">
                            Данные отсутствуют
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

@endsection
