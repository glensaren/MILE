@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body text-center">
                <h1 class="card-title mb-4">Система хранения вещей</h1>
                <p class="lead mb-4">Управляйте своими вещами и делитесь ими с другими пользователями</p>
                
                @auth
                <div class="row mt-4">
                    <div class="col-md-6 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">Мои вещи</h5>
                                <a href="{{ route('things.index') }}" class="btn btn-primary">Управление вещами</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">В пользовании</h5>
                                <a href="{{ route('uses.my') }}" class="btn btn-primary">Просмотр</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('things.create') }}" class="btn btn-success btn-lg w-100">+ Добавить вещь</a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('places.index') }}" class="btn btn-info btn-lg w-100">Места хранения</a>
                    </div>
                </div>
                @else
                <div class="row mt-4">
                    <div class="col-md-6 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">Вход в систему</h5>
                                <p class="card-text">Уже есть аккаунт?</p>
                                <a href="{{ route('login') }}" class="btn btn-primary">Войти</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">Регистрация</h5>
                                <p class="card-text">Создайте новый аккаунт</p>
                                <a href="{{ route('register') }}" class="btn btn-success">Зарегистрироваться</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h4>Возможности системы:</h4>
                    <ul class="list-group">
                        <li class="list-group-item">Учет личных вещей и их описания</li>
                        <li class="list-group-item">Управление местами хранения</li>
                        <li class="list-group-item">Передача вещей другим пользователям</li>
                        <li class="list-group-item">Отслеживание гарантийных сроков</li>
                    </ul>
                </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection