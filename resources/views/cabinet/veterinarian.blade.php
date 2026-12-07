@extends('layouts.app')

@section('title', 'Кабінет ветеринара')

@section('content')
    <h1>Кабінет ветеринара</h1>

    @if (! $veterinarian)
        <p>Ваш обліковий запис ще не прив'язано до картки ветеринара. Зверніться до адміністратора.</p>
    @else
        <p><strong>ПІБ:</strong> {{ $veterinarian->name }}</p>
        <p><strong>Посада:</strong> {{ $veterinarian->position }}</p>
        <p><strong>Спеціалізація:</strong> {{ $veterinarian->specialization }}</p>
        <p><strong>Досвід:</strong> {{ $veterinarian->experience_years }} р.</p>
        <p><strong>Телефон:</strong> {{ $veterinarian->phone ?? 'не вказано' }}</p>

        <h2>Мої послуги ({{ $veterinarian->services->count() }})</h2>
        @forelse ($veterinarian->services as $service)
            <span class="tag">{{ $service->title }}</span>
        @empty
            <p>Послуг не призначено.</p>
        @endforelse

        <p>
            <a href="{{ route('veterinarians.edit', $veterinarian) }}">Редагувати мою картку</a> |
            <a href="{{ route('veterinarians.services.edit', $veterinarian) }}">Змінити мої послуги</a> |
            <a href="{{ route('veterinarians.show', $veterinarian) }}">Публічна картка</a>
        </p>
    @endif
@endsection
