<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreGiangVienRequest;
use App\Http\Requests\UpdateGiangVienRequest;
use App\Models\BangCap;
use App\Models\DonVi;
use App\Models\GiangVien;
use Illuminate\Http\Request;
class GiangVienController extends Controller
{
    public function index(Request $request)
    {
        $tuKhoa = $request->input('tu_khoa');
        $maGv = $request->input('ma_gv');
        $donViId = $request->input('donvi_id');
        $bangCapId = $request->input('bangcap_id');
                
        $giangViens = GiangVien::with(['donVi.parent', 'bangCap'])
            ->when($tuKhoa, function ($query, $tuKhoa) {
                $query->where(function ($query) use ($tuKhoa) {
                    $query->where('ho_ten', 'like', '%' . $tuKhoa . '%')
                        ->orWhere('email', 'like', '%' . $tuKhoa . '%');
                });
            })
            ->when($maGv, function ($query, $maGv) {
                $query->where('ma_gv', 'like', '%' . $maGv . '%');
            })
            ->when($donViId, function ($query, $donViId) {
                $dsDonVi = DonVi::where('id', $donViId)->orWhere('parent_id', $donViId)->pluck('id');
                $query->whereIn('donvi_id', $dsDonVi);
            })
            ->when($bangCapId, function ($query, $bangCapId) {
                $query->where('bangcap_id', $bangCapId);
            })
            ->orderBy('ma_gv')
            ->paginate(10)
            ->withQueryString();
        $khoas = DonVi::with('children')->whereNull('parent_id')->get();
        $bangCaps = BangCap::all();
        return view('giangvien.index', compact('giangViens', 'khoas', 'bangCaps', 'tuKhoa', 'maGv', 'donViId', 'bangCapId'));
    }
    public function create()
    {
        $khoas = DonVi::with('children')->whereNull('parent_id')->get();
        $bangCaps = BangCap::all();
        return view('giangvien.create', compact('khoas', 'bangCaps'));
    }
    public function store(StoreGiangVienRequest $request)
    {
        $data = $request->validated();
        $data['ma_gv'] = GiangVien::taoMaMoi();
        $giangVien = GiangVien::create($data);
        return redirect()->route('giangvien.index')
            ->with('success', 'Đã thêm giảng viên ' . $giangVien->ho_ten . ' (mã ' . $giangVien->ma_gv . ').');
    }
    public function show(GiangVien $giangvien)
    {
        $giangVien = $giangvien->load(['donVi.parent', 'bangCap']);
        return view('giangvien.show', compact('giangVien'));
    }
    public function edit(GiangVien $giangvien)
    {
        $giangVien = $giangvien;
        $khoas = DonVi::with('children')->whereNull('parent_id')->get();
        $bangCaps = BangCap::all();
        return view('giangvien.edit', compact('giangVien', 'khoas', 'bangCaps'));
    }
    public function update(UpdateGiangVienRequest $request, GiangVien $giangvien)
    {
        $giangvien->update($request->validated());
        return redirect()->route('giangvien.show', $giangvien)
            ->with('success', 'Cập nhật thông tin giảng viên thành công!');
    }
    public function destroy(GiangVien $giangvien)
    {
        if ($giangvien->user()->exists()) {
            return redirect()->route('giangvien.index')
                ->with('error', 'Không thể xóa giảng viên ' . $giangvien->ho_ten . ' vì đã có tài khoản đăng nhập.');
        }
        $giangvien->delete();
        return redirect()->route('giangvien.index')
            ->with('success', 'Đã xóa giảng viên ' . $giangvien->ho_ten . '.');
    }
}