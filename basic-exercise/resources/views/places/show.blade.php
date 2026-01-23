@extends('layouts.app')

@section('title', $place->name)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h1 class="card-title mb-0">{{ $place->name }}</h1>
                            @if($place->description)
                                <p class="text-muted">{{ $place->description }}</p>
                            @endif
                        </div>
                        
                        <div class="btn-group">
                            <a href="{{ route('places.edit', $place) }}" class="btn btn-warning">
                                <i class="bi bi-pencil"></i> Редактировать
                            </a>
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                <i class="bi bi-trash"></i> Удалить
                            </button>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Статус места</h5>
                                    <div class="mt-2">
                                        @if($place->repair)
                                            <span class="badge bg-warning fs-6 p-2">
                                                <i class="bi bi-tools"></i> В ремонте/мойке
                                            </span>
                                        @endif
                                        @if($place->work)
                                            <span class="badge bg-info fs-6 p-2">
                                                <i class="bi bi-briefcase"></i> В работе
                                            </span>
                                        @endif
                                        @if(!$place->repair && !$place->work)
                                            <span class="badge bg-success fs-6 p-2">
                                                <i class="bi bi-check-circle"></i> Активно
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Информация</h5>
                                    <ul class="list-unstyled">
                                        <li class="mb-2">
                                            <strong><i class="bi bi-calendar-plus"></i> Создано:</strong>
                                            {{ $place->created_at->format('d.m.Y H:i') }}
                                        </li>
                                        <li class="mb-2">
                                            <strong><i class="bi bi-calendar-check"></i> Обновлено:</strong>
                                            {{ $place->updated_at->format('d.m.Y H:i') }}
                                        </li>
                                        <li>
                                            <strong><i class="bi bi-box"></i> Вещей в месте:</strong>
                                            <span class="badge bg-primary fs-6">{{ $place->things()->count() }}</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Вещи в этом месте -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="bi bi-box-seam"></i> Вещи в этом месте
                                <span class="badge bg-secondary">{{ $place->things()->count() }}</span>
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($place->things()->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Название</th>
                                                <th>Владелец</th>
                                                <th>Количество</th>
                                                <th>Пользователь</th>
                                                <th>Действия</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($place->uses as $use)
                                            <tr>
                                                <td>
                                                    <a href="{{ route('things.show', $use->thing) }}">
                                                        {{ $use->thing->name }}
                                                    </a>
                                                </td>
                                                <td>
                                                    @if($use->thing->master == auth()->id())
                                                        <span class="badge bg-primary">Я</span>
                                                    @else
                                                        {{ $use->thing->owner->name }}
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-info">{{ $use->amount }} шт.</span>
                                                </td>
                                                <td>
                                                    @if($use->user_id == auth()->id())
                                                        <span class="badge bg-success">Я</span>
                                                    @else
                                                        {{ $use->user->name }}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($use->thing->master == auth()->id() || $use->user_id == auth()->id())
                                                    <form action="{{ route('uses.destroy', $use) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                                onclick="return confirm('Завершить использование вещи в этом месте?')">
                                                            <i class="bi bi-x-circle"></i> Завершить
                                                        </button>
                                                    </form>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="bi bi-inbox display-1 text-muted"></i>
                                    <p class="lead mt-3">В этом месте пока нет вещей</p>
                                    <a href="{{ route('things.index') }}" class="btn btn-primary">
                                        <i class="bi bi-plus-circle"></i> Добавить вещь
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('places.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Назад к списку мест
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-house"></i> На главную
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Быстрые действия</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('places.edit', $place) }}" class="btn btn-warning">
                            <i class="bi bi-pencil-square"></i> Редактировать место
                        </a>
                        <a href="{{ route('things.create') }}?place_id={{ $place->id }}" class="btn btn-success">
                            <i class="bi bi-plus-circle"></i> Добавить вещь в это место
                        </a>
                        <a href="{{ route('things.index') }}" class="btn btn-primary">
                            <i class="bi bi-box-seam"></i> Все мои вещи
                        </a>
                    </div>
                    
                    <hr>
                    
                    <div class="mt-3">
                        <h6>Статистика по месту:</h6>
                        <div class="list-group">
                            <div class="list-group-item d-flex justify-content-between">
                                <span>Всего вещей:</span>
                                <span class="badge bg-primary rounded-pill">{{ $place->things()->count() }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between">
                                <span>Мои вещи:</span>
                                <span class="badge bg-success rounded-pill">
                                    {{ $place->things()->where('master', auth()->id())->count() }}
                                </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between">
                                <span>Чужие вещи:</span>
                                <span class="badge bg-info rounded-pill">
                                    {{ $place->things()->where('master', '!=', auth()->id())->count() }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно подтверждения удаления -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Подтверждение удаления</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Вы уверены, что хотите удалить место <strong>"{{ $place->name }}"</strong>?</p>
                @if($place->things()->count() > 0)
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        Внимание! В этом месте находится {{ $place->things()->count() }} вещ(ей).
                        При удалении места все записи об использовании в этом месте будут удалены.
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <form action="{{ route('places.destroy', $place) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Удалить</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        margin-bottom: 1.5rem;
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid rgba(0, 0, 0, 0.125);
    }
    .badge {
        font-size: 0.85em;
    }
    .list-group-item {
        border: none;
        padding: 0.75rem 0;
    }
</style>

<!-- Bootstrap Icons (если не подключены) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
@endsection