@extends('layouts.app')

@section('title', $thing->name)

@section('content')
<div class="container">
    <h1>{{ $thing->name }}</h1>
    
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Информация о вещи</h5>
            
            <div class="mb-3">
                <strong>Описание:</strong>
                <p>{{ $thing->description ?: 'Описание отсутствует' }}</p>
            </div>
            
            @if($thing->wrnt)
            <div class="mb-3">
                <strong>Срок годности/гарантии:</strong>
                <p>{{ $thing->wrnt->format('d.m.Y') }}</p>
            </div>
            @endif
            
            <div class="mb-3">
                <strong>Владелец:</strong>
                <p>{{ $thing->owner->name }}</p>
            </div>
            
            <div class="mb-3">
                <strong>Дата создания:</strong>
                <p>{{ $thing->created_at->format('d.m.Y H:i') }}</p>
            </div>
            
            <div class="d-flex gap-2">
    <a href="{{ route('things.edit', $thing) }}" class="btn btn-warning">
        <i class="bi bi-pencil"></i> Редактировать
    </a>
    
    <!-- Две разные кнопки для разных действий -->
    <a href="{{ route('uses.assign', ['thing' => $thing, 'self' => true]) }}" class="btn btn-primary">
        <i class="bi bi-box"></i> Положить в место
    </a>
    
    <a href="{{ route('uses.assign', $thing) }}" class="btn btn-success">
        <i class="bi bi-send"></i> Передать другому
    </a>
    
    <form action="{{ route('things.destroy', $thing) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" 
                onclick="return confirm('Удалить вещь?')">
            <i class="bi bi-trash"></i> Удалить
        </button>
    </form>
    
    <a href="{{ route('things.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Назад
    </a>
</div>
        </div>
    </div>
</div>
@endsection