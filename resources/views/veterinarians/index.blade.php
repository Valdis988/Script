@extends('layouts.app')

@section('title', 'Наші спеціалісти')

@section('content')
    <h1>Наші спеціалісти</h1>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <form method="GET" action="{{ route('veterinarians.index') }}" class="filter">
        <label for="position">Посада:</label>
        <select id="position" name="position" onchange="this.form.submit()">
            <option value="">Усі</option>
            @foreach ($positions as $item)
                <option value="{{ $item }}" @selected($item === $position)>{{ $item }}</option>
            @endforeach
        </select>
        <noscript><button type="submit">Фільтрувати</button></noscript>
        @if ($position)
            <a href="{{ route('veterinarians.index') }}">Скинути</a>
        @endif
    </form>

    @can('create', App\Models\Veterinarian::class)
        <p>
            <a class="btn" href="{{ route('veterinarians.create') }}">Додати ветеринара</a>
        </p>
    @endcan

    <div class="vet-grid">
        @forelse ($veterinarians as $veterinarian)
            <div class="vet-card">
                <h3>
                    <a href="{{ route('veterinarians.show', $veterinarian) }}">
                        {{ $veterinarian->name }}
                    </a>
                </h3>
                <p class="vet-position">{{ $veterinarian->position }}</p>
                <p>Спеціалізація: {{ $veterinarian->specialization }}. Досвід: {{ $veterinarian->experience_years }} р.</p>

                @canany(['update', 'delete'], $veterinarian)
                    <div class="actions">
                        @can('update', $veterinarian)
                            <a href="{{ route('veterinarians.edit', $veterinarian) }}">Редагувати</a>
                            <a href="{{ route('veterinarians.services.edit', $veterinarian) }}">Послуги</a>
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
                    </div>
                @endcanany
            </div>
        @empty
            <p>Ветеринарів не знайдено.</p>
        @endforelse
    </div>

    {{ $veterinarians->links() }}
@endsection
