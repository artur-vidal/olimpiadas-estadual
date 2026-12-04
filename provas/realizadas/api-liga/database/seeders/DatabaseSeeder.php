<?php

namespace Database\Seeders;

use App\Models\Equipe;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $equipes = json_decode(Storage::get('equipes.json'), true);
        Equipe::query()->insert($equipes);
    }
}
