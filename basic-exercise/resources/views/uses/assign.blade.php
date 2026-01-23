
@extends('layouts.app')

@section('title', 'Разместить вещь')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h1 class="card-title mb-4">
                        @if(request()->has('self'))
                            Положить вещь в место хранения
                        @else
                            Передать вещь
                        @endif
                    </h1>
                    
                    <p class="text-muted mb-4">
                        Вещь: <strong>{{ $thing->name }}</strong><br>
                        Владелец: <strong>{{ $thing->owner->name }}</strong>
                    </p>

                    @php
                        $currentUse = $thing->uses()->first();
                    @endphp

                    @if($currentUse)
                    <div class="alert alert-warning mb-3">
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>Внимание!</strong> Эта вещь уже размещена:
                        <br>
                        У пользователя: <strong>{{ $currentUse->user->name }}</strong>
                        <br>
                        В месте: <strong>{{ $currentUse->place->name }}</strong>
                        <br>
                        Количество: <strong>{{ $currentUse->amount }} шт.</strong>
                        <br>
                        <small>При новом размещении текущее будет удалено.</small>
                    </div>
                    @endif
                    
                    <form action="{{ route('uses.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="thing_id" value="{{ $thing->id }}">
                        
                        <div class="mb-3">
                            <label for="user_id" class="form-label">
                                @if(request()->has('self'))
                                    Пользователь
                                @else
                                    Кому передать *
                                @endif
                            </label>
                            <select class="form-control" id="user_id" name="user_id" required>
                                <option value="">Выберите пользователя</option>
                                <option value="{{ Auth::id() }}" selected>
                                    {{ Auth::user()->name }} (я)
                                </option>
                                <optgroup label="Другие пользователи">
                                    @foreach($users as $user)
                                        @if($user->id != Auth::id())
                                            <option value="{{ $user->id }}">
                                                {{ $user->name }} ({{ $user->email }})
                                            </option>
                                        @endif
                                    @endforeach
                                </optgroup>
                            </select>
                            <div class="form-text">
                                @if(request()->has('self'))
                                    Выберите себя, чтобы просто положить вещь в место хранения
                                @else
                                    Выберите себя или другого пользователя
                                @endif
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="place_id" class="form-label">Место хранения *</label>
                            <select class="form-control" id="place_id" name="place_id" required>
                                <option value="">Выберите место</option>
                                @foreach($places as $place)
                                <option value="{{ $place->id }}" @if($currentUse && $currentUse->place_id == $place->id) selected @endif>
                                    {{ $place->name }}
                                    @if($place->repair) 
                                        <span class="badge bg-warning">Ремонт</span>
                                    @endif
                                    @if($place->work) 
                                        <span class="badge bg-info">В работе</span>
                                    @endif
                                    @if(!$place->repair && !$place->work)
                                        <span class="badge bg-success">Активно</span>
                                    @endif
                                </option>
                                @endforeach
                            </select>
                            <div class="form-text">
                                Где будет находиться вещь
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="amount" class="form-label">Количество *</label>
                            <input type="number" class="form-control" id="amount" name="amount" 
                                   value="{{ $currentUse ? $currentUse->amount : 1 }}" min="1" required>
                            <div class="form-text">
                                Сколько единиц этой вещи
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('things.show', $thing) }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Назад
                            </a>
                            
                            <div class="btn-group">
                                <button type="submit" class="btn btn-success">
                                    @if(request()->has('self'))
                                        <i class="bi bi-check-circle"></i> Разместить
                                    @else
                                        <i class="bi bi-send"></i> Передать
                                    @endif
                                </button>
                                
                                @if(!request()->has('self'))
                                <a href="{{ route('uses.assign', ['thing' => $thing->id, 'self' => true]) }}" 
                                   class="btn btn-primary">
                                    <i class="bi bi-box"></i> Просто положить в место
                                </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    .card {
        margin-bottom: 1.5rem;
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    .btn-group .btn {
        margin-left: 0.5rem;
    }
    .form-text {
        font-size: 0.875rem;
        color: #6c757d;
    }
    .badge {
        font-size: 0.75em;
        margin-left: 0.25rem;
    }
</style>
@endsection
