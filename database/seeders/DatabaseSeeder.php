<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DonViSeeder::class,
            BangCapSeeder::class,
            VaiTroSeeder::class,
            GiangVienSeeder::class,
            UserSeeder::class,
        ]);
    }
}