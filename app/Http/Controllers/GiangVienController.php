<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreGiangVienRequest;
use App\Http\Requests\UpdateGiangVienRequest;
use App\Models\BangCap;
use App\Models\DonVi;
use App\Models\GiangVien;
use App\Models\VaiTro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
class GiangVienController extends Controller
{
    public function index(Request $request)
    {
        $tuKhoa = $request->input('tu_khoa');
        $maGv = $request->input('ma_gv');
        $donViId = $request->input('donvi_id');
        $bangCapId = $request->input('bangcap_id');
        $giangViens = GiangVien::with(['donVi.parent', 'bangCap'])
            ->hienThiCho(auth()->user())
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
        Gate::authorize('create', GiangVien::class);
        $khoas = DonVi::with('children')->whereNull('parent_id')->get();
        $bangCaps = BangCap::all();
        return view('giangvien.create', compact('khoas', 'bangCaps'));
    }
    public function store(StoreGiangVienRequest $request)
    {
        Gate::authorize('create', GiangVien::class);
        $data = $request->validated();
        $data['ma_gv'] = GiangVien::taoMaMoi();
        $giangVien = GiangVien::create($data);
        return redirect()->route('giangvien.index')
            ->with('success', 'Đã thêm giảng viên ' . $giangVien->ho_ten . ' (mã ' . $giangVien->ma_gv . ').');
    }
    public function show(GiangVien $giangvien)
    {
        Gate::authorize('view', $giangvien);
        $giangVien = $giangvien->load(['donVi.parent', 'bangCap']);
        return view('giangvien.show', compact('giangVien'));
    }
    public function edit(GiangVien $giangvien)
    {
        Gate::authorize('update', $giangvien);
        $giangVien = $giangvien;
        $khoas = DonVi::with('children')->whereNull('parent_id')->get();
        $bangCaps = BangCap::all();
        $vaiTros = VaiTro::where('ma_vai_tro', '!=', 'admin')->get();
        return view('giangvien.edit', compact('giangVien', 'khoas', 'bangCaps', 'vaiTros'));
    }
    public function update(UpdateGiangVienRequest $request, GiangVien $giangvien)
    {
        Gate::authorize('update', $giangvien);
        $data = $request->validated();
        $giangvien->update(collect($data)->except('vaitro_id')->all());
        if ($giangvien->user && $request->filled('vaitro_id')) {
            $giangvien->user->update(['vaitro_id' => $data['vaitro_id']]);
        }
        return redirect()->route('giangvien.show', $giangvien)
            ->with('success', 'Cập nhật thông tin giảng viên thành công!');
    }
    public function destroy(GiangVien $giangvien)
    {
        Gate::authorize('delete', $giangvien);
        if ($giangvien->user()->exists()) {
            return redirect()->route('giangvien.index')
                ->with('error', 'Không thể xóa giảng viên ' . $giangvien->ho_ten . ' vì đã có tài khoản đăng nhập.');
        }
        $giangvien->delete();
        return redirect()->route('giangvien.index')
            ->with('success', 'Đã xóa giảng viên ' . $giangvien->ho_ten . '.');
    }
}