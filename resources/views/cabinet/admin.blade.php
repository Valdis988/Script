@extends('layouts.app')

@section('title', 'Кабінет адміністратора')

@section('content')
    <h1>Кабінет адміністратора</h1>

    <h2>Клініка</h2>
    <p>Ветеринарів у базі: <b>{{ $vets }}</b></p>
    <p>З них мають обліковий запис: <b>{{ $vetAccounts }}</b></p>
    <p>Користувачів системи: <b>{{ $users }}</b></p>

    <h2>Блог</h2>
    <p>Записів блогу: <b>{{ $total }}</b></p>
    <p>Авторів: <b>{{ $authors }}</b></p>

    <p>
        <a href="{{ route('veterinarians.admin') }}">Керувати ветеринарами</a> |
        <a href="{{ route('blog.admin') }}">Керувати записами</a> |
        <a href="{{ route('users.index') }}">Користувачі</a> |
        <a href="{{ route('stats.pages') }}">Статистика</a>
    </p>
@endsection
