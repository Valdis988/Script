<?php

namespace App\Http\Controllers;

use App\Http\Requests\VeterinarianRequest;
use App\Models\Service;
use App\Models\Veterinarian;
use App\Queries\VeterinarianFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class VeterinarianController extends Controller
{
    public function index(Request $request)
    {
        $position = $request->query('position');

        $veterinarians = Veterinarian::query()
            ->withCount('services')
            ->when($position, fn ($query) => $query->where('position', $position))
            ->orderBy('name')
            ->paginate(5)
            ->withQueryString();

        $positions = Veterinarian::query()
            ->distinct()
            ->orderBy('position')
            ->pluck('position');

        return view('veterinarians.index', compact('veterinarians', 'positions', 'position'));
    }

    public function create()
    {
        Gate::authorize('create', Veterinarian::class);

        return view('veterinarians.create');
    }

    public function store(VeterinarianRequest $request)
    {
        Gate::authorize('create', Veterinarian::class);

        Veterinarian::create($request->validated());

        return redirect()
            ->route('veterinarians.index')
            ->with('success', 'Ветеринара успішно додано.');
    }

    public function show(Veterinarian $veterinarian)
    {
        return view('veterinarians.show', compact('veterinarian'));
    }

    public function edit(Veterinarian $veterinarian)
    {
        Gate::authorize('update', $veterinarian);

        return view('veterinarians.edit', compact('veterinarian'));
    }

    public function update(VeterinarianRequest $request, Veterinarian $veterinarian)
    {
        Gate::authorize('update', $veterinarian);

        $veterinarian->update($request->validated());

        return redirect()
            ->route('veterinarians.show', $veterinarian)
            ->with('success', 'Дані ветеринара оновлено.');
    }

    public function destroy(Veterinarian $veterinarian)
    {
        Gate::authorize('delete', $veterinarian);

        $veterinarian->delete();

        return redirect()
            ->route('veterinarians.index')
            ->with('success', 'Ветеринара видалено.');
    }

    public function admin(Request $request, VeterinarianFilter $filter)
    {
        Gate::authorize('viewAny', Veterinarian::class);

        $input = $request->validate([
            'name'           => ['nullable', 'string', 'max:100'],
            'specialization' => ['nullable', 'string', 'max:255'],
            'serviceName'    => ['nullable', 'string', 'max:200'],
            'service_id'     => ['nullable', 'integer', 'exists:services,id'],
            'sort'           => ['nullable', 'string', 'max:30'],
        ]);

        $veterinarians = $filter->apply($input)
            ->paginate(10)
            ->withQueryString();

        $services = Service::with('translations')
            ->get()
            ->mapWithKeys(fn ($s) => [$s->id => $s->name ?? 'Послуга #' . $s->id])
            ->sort();

        return view('veterinarians.admin', compact('veterinarians', 'services'));
    }
}
