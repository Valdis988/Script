@extends('layouts.app')

@section('title', $veterinarian->name)

@section('content')
    <h1>{{ $veterinarian->name }}</h1>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <p><strong>Посада:</strong> {{ $veterinarian->position }}</p>
    <p><strong>Спеціалізація:</strong> {{ $veterinarian->specialization }}</p>
    <p><strong>Досвід:</strong> {{ $veterinarian->experience_years }} р.</p>
    <p><strong>Телефон:</strong> {{ $veterinarian->phone ?? 'не вказано' }}</p>

    @can('update', $veterinarian)
        <p><a href="{{ route('veterinarians.edit', $veterinarian) }}">Редагувати</a></p>
    @endcan

    @can('delete', $veterinarian)
        <form method="POST"
              action="{{ route('veterinarians.destroy', $veterinarian) }}"
              onsubmit="return confirm('Видалити цього ветеринара?')">
            @csrf
            @method('DELETE')
            <button type="submit">Видалити</button>
        </form>
    @endcan

    <p><a href="{{ route('veterinarians.index') }}">← Повернутися до списку</a></p>

    <h2>Послуги</h2>
    <div class="tags">
        @forelse ($veterinarian->services as $service)
            <span class="tag">{{ $service->title }}</span>
        @empty
            <span>Послуг не призначено.</span>
        @endforelse
    </div>

    @can('update', $veterinarian)
        <p>
            <a href="{{ route('veterinarians.services.edit', $veterinarian) }}">Керувати послугами</a>
        </p>
    @endcan
@endsection
