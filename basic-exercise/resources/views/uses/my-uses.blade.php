@extends('layouts.app')

@section('title', 'Вещи в пользовании')

@section('content')
<div class="container">
    <h1>Вещи в пользовании</h1>
    
    @if($uses->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Вещь</th>
                    <th>Владелец</th>
                    <th>Место</th>
                    <th>Количество</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($uses as $use)
                <tr>
                    <td>{{ $use->thing->name }}</td>
                    <td>{{ $use->thing->owner->name }}</td>
                    <td>{{ $use->place->name }}</td>
                    <td>{{ $use->amount }}</td>
                    <td>
                        <a href="{{ route('things.show', $use->thing) }}" class="btn btn-sm btn-info">Просмотр</a>
                        <form action="{{ route('uses.destroy', $use) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Вернуть</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Вам пока не передавали вещи</p>
    @endif
    
    <a href="{{ route('home') }}" class="btn btn-secondary">На главную</a>
</div>
@endsection