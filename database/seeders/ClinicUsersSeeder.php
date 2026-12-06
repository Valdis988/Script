<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Veterinarian;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ClinicUsersSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('Lab9-Temporary!');


        $admin = User::updateOrCreate(
            ['email' => 'admin.lab9@example.test'],
            ['name' => 'Олена Адміністратор', 'password' => $password]
        );
        $admin->syncRoles(['admin']);


        $links = [
            'vet1.lab9@example.test' => 'Олександр Коваленко',
            'vet2.lab9@example.test' => 'Олена Шевченко',
        ];

        foreach ($links as $email => $vetName) {
            $vet = Veterinarian::where('name', $vetName)->first();

            if (! $vet) {
                $this->command->warn("Ветеринара «{$vetName}» не знайдено — пропускаю.");
                continue;
            }

            $user = User::updateOrCreate(
                ['email' => $email],
                ['name' => $vetName, 'password' => $password]
            );
            $user->syncRoles(['veterinarian']);

            $vet->user_id = $user->id;
            $vet->save();

            $this->command->info("{$email} → картка #{$vet->id} ({$vetName})");
        }


        $vetUser = User::where('email', 'vet1.lab9@example.test')->first();
        $own     = $vetUser?->veterinarian;
        $foreign = Veterinarian::where('id', '!=', $own?->id)->first();

        if ($own && $foreign) {
            $yes = fn (bool $v) => $v ? 'true' : 'false';
            $this->command->info('vet1 редагує свою картку:   ' . $yes($vetUser->can('update', $own)) . '   (очікується true)');
            $this->command->info('vet1 редагує чужу картку:   ' . $yes($vetUser->can('update', $foreign)) . '  (очікується false)');
            $this->command->info('vet1 видаляє свою картку:   ' . $yes($vetUser->can('delete', $own)) . '  (очікується false)');
            $this->command->info('admin редагує чужу картку:  ' . $yes($admin->can('update', $foreign)) . '   (очікується true)');
        }
    }
}
