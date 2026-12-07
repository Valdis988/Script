@extends('layouts.app')
@section('title', 'Довідник країн')
@section('content')
    <h1>Довідник країн</h1>

    {{-- ДКР: керувати довідником може лише той, хто має дозвіл manageCountries (admin) --}}
    @can('manageCountries')
        <p>
            <a href="{{ route('country.create') }}">
                Додати країну
            </a>
        </p>
    @endcan

    <table>
        <thead>
        <tr>
            <th>#</th>
            <th>Код</th>
            <th>Назва</th>
            <th>Населення</th>
            <th>Дії</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($countries as $i => $country)
            <tr>
                <td>
                    {{ $countries->firstItem() + $i }}
                </td>
                <td>
                    {{ $country->code }}
                </td>
                <td>
                    <a href="{{ route('country.show', $country) }}">
                        {{ $country->name }}
                    </a>
                </td>
                <td>
                    {{
                   number_format($country->population, 0, ',', ' ')
                   }}
                </td>
                <td>
                    @can('manageCountries')
                        <a href="{{ route('country.edit', $country) }}">
                            Редагувати
                        </a>
                    @else
                        —
                    @endcan
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Країн немає.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
    {{ $countries->links() }}
@endsection
