<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // $this->call([
        //     DepartmentSeeder::class,
        //     UserSeeder::class,
        //     PostSeeder::class,
        //     PostCommentSeeder::class, // Aquela que criamos com a função recursiva da treta
        //     ChatSeeder::class,
        // ]);
        $this->call([
            PublicDemoSeeder::class,
        ]);
    }
}
