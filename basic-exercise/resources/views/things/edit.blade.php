@extends('layouts.app')

@section('title', 'Редактировать вещь')

@section('content')
<div class="container">
    <h1>Редактировать вещь</h1>
    
    <form action="{{ route('things.update', $thing) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="name" class="form-label">Название *</label>
            <input type="text" class="form-control" id="name" name="name" 
                   value="{{ old('name', $thing->name) }}" required>
        </div>
        
        <div class="mb-3">
            <label for="description" class="form-label">Описание</label>
            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $thing->description) }}</textarea>
        </div>
        
        <div class="mb-3">
            <label for="wrnt" class="form-label">Срок годности/гарантии</label>
            <input type="date" class="form-control" id="wrnt" name="wrnt" 
                   value="{{ old('wrnt', $thing->wrnt ? $thing->wrnt->format('Y-m-d') : '') }}">
        </div>
        
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Обновить</button>
            <a href="{{ route('things.index') }}" class="btn btn-secondary">Отмена</a>
        </div>
    </form>
</div>
@endsection