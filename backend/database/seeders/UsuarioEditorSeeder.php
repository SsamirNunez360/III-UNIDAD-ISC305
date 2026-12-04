<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioEditorSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'editor@clase.test')->first();

        if (!$user) {
            $user = new User();
        }

        $user->name = 'Editor de practica';
        $user->email = 'editor@clase.test';
        $user->username = 'editor';
        $user->password = Hash::make('12345678');
        $user->save();
    }
}
