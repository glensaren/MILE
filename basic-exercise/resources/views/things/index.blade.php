@extends('layouts.app')

@section('title', 'Мои вещи')

@section('content')
<div class="container">
    <h1>Мои вещи</h1>
    
    <a href="{{ route('things.create') }}" class="btn btn-primary mb-3">Добавить вещь</a>
    
    @if($things && $things->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Описание</th>
                        <th>Срок годности</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($things as $thing)
                    <tr>
                        <td>
                            <a href="{{ route('things.show', $thing) }}">{{ $thing->name }}</a>
                        </td>
                        <td>{{ Str::limit($thing->description, 50) }}</td>
                        <td>
                            @if($thing->wrnt)
                                {{ $thing->wrnt->format('d.m.Y') }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
    <div class="btn-group btn-group-sm">
        <a href="{{ route('things.show', $thing) }}" class="btn btn-info">
            <i class="bi bi-eye"></i>
        </a>
        <a href="{{ route('things.edit', $thing) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i>
        </a>
        
        <div class="btn-group" role="group">
            <button type="button" class="btn btn-success dropdown-toggle" 
                    data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-box-arrow-right"></i>
            </button>
            <ul class="dropdown-menu">
                <li>
                    <a class="dropdown-item" href="{{ route('uses.assign', ['thing' => $thing, 'self' => true]) }}">
                        <i class="bi bi-box"></i> Положить в место
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('uses.assign', $thing) }}">
                        <i class="bi bi-send"></i> Передать другому
                    </a>
                </li>
            </ul>
        </div>
        
        <form action="{{ route('things.destroy', $thing) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" 
                    onclick="return confirm('Удалить вещь?')">
                <i class="bi bi-trash"></i>
            </button>
        </form>
    </div>
</td>

<td>
    @if($thing->uses()->count() > 0)
        @php $use = $thing->uses->first(); @endphp
        <span class="badge bg-info">
            У {{ $use->user->name }}
            @if($use->amount > 1)
                ({{ $use->amount }} шт.)
            @endif
        </span>
    @else
        <span class="badge bg-secondary">У владельца</span>
    @endif
</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info">
            У вас пока нет вещей. <a href="{{ route('things.create') }}">Добавить первую вещь</a>
        </div>
    @endif
    
    <a href="{{ route('home') }}" class="btn btn-secondary mt-3">На главную</a>
</div>
@endsection