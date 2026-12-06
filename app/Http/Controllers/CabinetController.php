<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use App\Models\Veterinarian;

class CabinetController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return view('cabinet.admin', [
                'total'       => Blog::count(),
                'authors'     => User::role('author')->count(),
                'vets'        => Veterinarian::count(),
                'vetAccounts' => User::role('veterinarian')->count(),
                'users'       => User::count(),
            ]);
        }

        if ($user->hasRole('veterinarian')) {
            return view('cabinet.veterinarian', [
                'veterinarian' => $user->veterinarian()
                    ->with('services.translations')
                    ->first(),
            ]);
        }

        if ($user->hasRole('author')) {
            return view('cabinet.author', [
                'own' => Blog::query()
                    ->where('user_id', $user->id)
                    ->orderByDesc('dt_created')
                    ->get(),
            ]);
        }

        abort(403);
    }
}
