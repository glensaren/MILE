@extends('layouts.app')

@section('title', 'Редактировать место хранения')

@section('content')
<div class="container">
    <h1>Редактировать место хранения</h1>
    
    <form action="{{ route('places.update', $place) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="name" class="form-label">Название *</label>
            <input type="text" class="form-control" id="name" name="name" 
                   value="{{ old('name', $place->name) }}" required>
        </div>
        
        <div class="mb-3">
            <label for="description" class="form-label">Описание</label>
            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $place->description) }}</textarea>
        </div>
        
        <div class="mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="repair" name="repair" value="1"
                       {{ old('repair', $place->repair) ? 'checked' : '' }}>
                <label class="form-check-label" for="repair">
                    Находится в ремонте/мойке
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="work" name="work" value="1"
                       {{ old('work', $place->work) ? 'checked' : '' }}>
                <label class="form-check-label" for="work">
                    Находится в работе
                </label>
            </div>
        </div>
        
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Обновить</button>
            <a href="{{ route('places.index') }}" class="btn btn-secondary">Отмена</a>
        </div>
    </form>
</div>
@endsection