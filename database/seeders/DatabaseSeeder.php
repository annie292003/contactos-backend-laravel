<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Image; // <-- AGREGA ESTA LÍNEA
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Creamos 10 usuarios usando su factory
        User::factory(10)->create()->each(function ($user) {
            
            // Por cada usuario creado, le generamos una imagen polimórfica en la tabla 'images'
            $user->image()->save(Image::factory()->make([
                'url' => 'https://picsum.photos/200/300'
            ]));
            
        });
    }
}
