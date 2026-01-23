@extends('layouts.app')

@section('title', 'Места хранения')

@section('content')
<div class="container">
    <h1>Места хранения</h1>
    
    <a href="{{ route('places.create') }}" class="btn btn-primary mb-3">Добавить место</a>
    
    @if($places && $places->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Описание</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($places as $place)
                    <tr>
                        <td>
                            <a href="{{ route('places.show', $place) }}">{{ $place->name }}</a>
                        </td>
                        <td>{{ Str::limit($place->description, 50) }}</td>
                        <td>
                            @if($place->repair)
                                <span class="badge bg-warning">Ремонт</span>
                            @endif
                            @if($place->work)
                                <span class="badge bg-info">В работе</span>
                            @endif
                            @if(!$place->repair && !$place->work)
                                <span class="badge bg-success">Активно</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('places.show', $place) }}" class="btn btn-info">Просмотр</a>
                                <a href="{{ route('places.edit', $place) }}" class="btn btn-warning">Редактировать</a>
                                <form action="{{ route('places.destroy', $place) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" 
                                            onclick="return confirm('Удалить место хранения?')">
                                        Удалить
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info">
            Места хранения отсутствуют. <a href="{{ route('places.create') }}">Добавить первое место</a>
        </div>
    @endif
    
    <a href="{{ route('home') }}" class="btn btn-secondary mt-3">На главную</a>
</div>
@endsection