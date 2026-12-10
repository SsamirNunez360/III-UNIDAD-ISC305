<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! app()->isLocal() || config('database.default') !== 'mysql'
            || config('database.connections.mysql.host') !== '127.0.0.1'
            || config('database.connections.mysql.database') !== 'db_pos'
            || filled(config('database.connections.mysql.url'))) {
            throw new RuntimeException('El seeder está reservado a db_pos en MySQL local.');
        }

        $email = getenv('MIPOS_SEED_ACTOR_EMAIL');

        if (! $email) {
            throw new RuntimeException('Defina MIPOS_SEED_ACTOR_EMAIL con el correo de una cuenta local existente.');
        }

        $actor = User::query()->where('email', $email)->firstOrFail();
        $productos = [
            'Arroz blanco', 'Frijol rojo', 'Café molido', 'Azúcar morena', 'Harina de maíz',
            'Aceite vegetal', 'Avena integral', 'Leche entera', 'Sal de mesa', 'Pasta corta',
        ];

        Auth::setUser($actor);

        try {
            DB::transaction(function () use ($productos): void {
                foreach ($productos as $indice => $nombre) {
                    Producto::withTrashed()->firstOrCreate(
                        ['codigo_interno' => sprintf('DEMO-POS-%02d', $indice + 1)],
                        ['nombre' => $nombre],
                    );
                }
            });
        } finally {
            Auth::forgetGuards();
        }
    }
}
