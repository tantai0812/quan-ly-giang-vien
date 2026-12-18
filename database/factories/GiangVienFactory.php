<?php
namespace Database\Factories;
use App\Models\BangCap;
use App\Models\DonVi;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
class GiangVienFactory extends Factory
{
    public function definition(): array
    {
        $hoTen = fake()->lastName() . ' ' . fake()->firstName();
        return [
            'ma_gv' => fake()->unique()->numerify('GV###'),
            'ho_ten' => $hoTen,
            'email' => Str::slug($hoTen, '.') . fake()->unique()->numberBetween(10, 99) . '@hactech.edu.vn',
            'so_dien_thoai' => '09' . fake()->numerify('########'),
            'donvi_id' => DonVi::whereNotNull('parent_id')->inRandomOrder()->value('id'),
            'bangcap_id' => BangCap::inRandomOrder()->value('id'),
        ];
    }
}