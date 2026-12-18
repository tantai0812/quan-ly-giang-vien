<?php
namespace Database\Seeders;
use App\Models\BangCap;
use App\Models\DonVi;
use App\Models\GiangVien;
use Illuminate\Database\Seeder;
class GiangVienSeeder extends Seeder
{
    public function run(): void
    {
        $khoa = DonVi::where('ten_don_vi', 'Khoa Công nghệ thông tin')->value('id');
        $toPhanMem = DonVi::where('ten_don_vi', 'Tổ Kỹ thuật phần mềm')->value('id');
        $toPhanCung = DonVi::where('ten_don_vi', 'Tổ Kỹ thuật phần cứng máy tính')->value('id');
        $thacSi = BangCap::where('ten_bang_cap', 'Thạc sĩ')->value('id');
        $tienSi = BangCap::where('ten_bang_cap', 'Tiến sĩ')->value('id');
        $daiHoc = BangCap::where('ten_bang_cap', 'Đại học')->value('id');
        $coDinh = [
            ['GV001', 'Trần Minh Đức', 'ductm@hactech.edu.vn', '0912345601', $khoa, $tienSi],
            ['GV002', 'Lê Thị Thu Hà', 'haltt@hactech.edu.vn', '0912345602', $toPhanMem, $thacSi],
            ['GV003', 'Phạm Quốc Huy', 'huypq@hactech.edu.vn', '0912345603', $toPhanMem, $daiHoc],
            ['GV004', 'Đỗ Thị Lan Anh', 'anhdtl@hactech.edu.vn', '0912345604', $toPhanCung, $thacSi],
        ];
        foreach ($coDinh as $gv) {
            GiangVien::create([
                'ma_gv' => $gv[0], 'ho_ten' => $gv[1], 'email' => $gv[2],
                'so_dien_thoai' => $gv[3], 'donvi_id' => $gv[4], 'bangcap_id' => $gv[5],
            ]);
        }
        for ($i = 5; $i <= 20; $i++) {
            GiangVien::factory()->create(['ma_gv' => sprintf('GV%03d', $i)]);
        }
    }
}