<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();


        $createPost    = Permission::findOrCreate('createPost', 'web');
        $updatePost    = Permission::findOrCreate('updatePost', 'web');
        $updateOwnPost = Permission::findOrCreate('updateOwnPost', 'web');

        $manageVets      = Permission::findOrCreate('manageVeterinarians', 'web');
        $updateVet       = Permission::findOrCreate('updateVeterinarian', 'web');
        $updateOwnVet    = Permission::findOrCreate('updateOwnVeterinarian', 'web');
        $manageCountries = Permission::findOrCreate('manageCountries', 'web');
        $viewStats       = Permission::findOrCreate('viewStats', 'web');

        $author = Role::findOrCreate('author', 'web');
        $author->syncPermissions([$createPost, $updateOwnPost]);

        $veterinarian = Role::findOrCreate('veterinarian', 'web');
        $veterinarian->syncPermissions([$updateOwnVet]);

        $admin = Role::findOrCreate('admin', 'web');
        $admin->syncPermissions([
            $createPost, $updatePost, $updateOwnPost,
            $manageVets, $updateVet, $updateOwnVet,
            $manageCountries, $viewStats,
        ]);
    }
}
