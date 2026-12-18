<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun contoh lokal (bukan kredensial produksi).
        User::factory()->create([
            'name' => 'Rani Putri',
            'email' => 'rani@rumahsakit.id',
        ]);
    }
}
